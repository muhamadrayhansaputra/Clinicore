<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('username'))) {
            $request->merge([
                'username' => Str::lower(trim($request->input('username'))),
            ]);
        }

        $request->validate([
            'username' => ['required', 'string', 'min:3', 'max:32', 'alpha_dash:ascii', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profilePicturePath = null;

        if ($request->hasFile('profile_picture')) {
            $profilePicturePath = $request->file('profile_picture')->store('profile-pictures', 'public');

            if (! is_string($profilePicturePath)) {
                throw new RuntimeException('Foto profil gagal disimpan.');
            }
        }

        $user = User::create([
            'name' => $request->username,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
            'profile_picture_path' => $profilePicturePath,
        ]);

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('status', 'Akun berhasil dibuat. Silakan masuk dengan username dan password Anda.');
    }
}
