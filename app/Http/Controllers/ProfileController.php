<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\GameAttempt;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        $user = $request->user('web');
        abort_unless($user instanceof User, 403);

        $gameHistory = $user->gameAttempts()
            ->with('gameLevel')
            ->whereNotNull('completed_at')
            ->latest('started_at')
            ->paginate(10)
            ->through(fn (GameAttempt $attempt): array => [
                'id' => $attempt->id,
                'mode' => $attempt->gameLevel->mode,
                'mode_label' => match ($attempt->gameLevel->mode) {
                    'kuis' => 'Kuis',
                    'tts' => 'Teka-Teki Silang',
                    'memory' => 'Memory Card',
                    default => $attempt->gameLevel->mode,
                },
                'level' => $attempt->gameLevel->level_number,
                'started_at' => $attempt->started_at
                    ->copy()
                    ->setTimezone('Asia/Jakarta')
                    ->format('d M Y, H:i').' WIB',
                'duration_seconds' => $attempt->duration_seconds,
                'points' => $attempt->points,
                'rating' => $attempt->rating(),
            ]);

        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user('web') instanceof MustVerifyEmail,
            'status' => session('status'),
            'gameHistory' => $gameHistory,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user('web');
        $validated = $request->validated();
        $user->username = $validated['username'];
        $user->name = $validated['username'];
        $user->email = $validated['email'];

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $oldProfilePicturePath = $user->profile_picture_path;

        if ($request->hasFile('profile_picture')) {
            $newProfilePicturePath = $request->file('profile_picture')->store('profile-pictures', 'public');

            if (! is_string($newProfilePicturePath)) {
                throw new RuntimeException('Foto profil gagal disimpan.');
            }

            $user->profile_picture_path = $newProfilePicturePath;
        }

        $user->save();

        if ($request->hasFile('profile_picture') && $oldProfilePicturePath !== null) {
            Storage::disk('public')->delete($oldProfilePicturePath);
        }

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password:web'],
        ]);

        $user = $request->user('web');

        Auth::guard('web')->logout();

        if ($user->profile_picture_path !== null) {
            Storage::disk('public')->delete($user->profile_picture_path);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
