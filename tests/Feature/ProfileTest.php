<?php

namespace Tests\Feature;

use App\Models\GameAttempt;
use App\Models\GameLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_shows_own_completed_game_history_with_start_time_and_duration(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        GameAttempt::factory()->for($user)->for($level)->create([
            'started_at' => '2026-11-28 15:04:00',
            'completed_at' => '2026-11-28 15:06:30',
            'duration_seconds' => 150,
            'points' => 38,
            'questions_snapshot' => array_fill(0, 5, []),
            'correct_count' => 4,
        ]);
        GameAttempt::factory()->for($otherUser)->for($level)->create();
        GameAttempt::factory()->for($user)->for($level)->create([
            'completed_at' => null,
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profile/Edit')
                ->has('gameHistory.data', 1)
                ->where('gameHistory.data.0.mode_label', 'Kuis')
                ->where('gameHistory.data.0.level', 1)
                ->where('gameHistory.data.0.started_at', '28 Nov 2026, 22:04 WIB')
                ->where('gameHistory.data.0.duration_seconds', 150)
                ->where('gameHistory.data.0.points', 38)
                ->where('gameHistory.data.0.rating', 'A'));
    }

    public function test_profile_page_can_be_opened_and_username_repaired_when_missing(): void
    {
        $user = User::factory()->create();
        DB::table('users')->where('id', $user->id)->update(['username' => null]);
        $user->refresh();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profile/Edit')
                ->where('auth.user.username', null));

        $this->patch('/profile', [
            'username' => 'recovered_user',
            'email' => $user->email,
        ])->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertSame('recovered_user', $user->fresh()->username);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'username' => 'Test_User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('test_user', $user->username);
        $this->assertSame('test_user', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'username' => $user->username,
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_profile_picture_can_be_updated(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/profile', [
            '_method' => 'patch',
            'username' => $user->username,
            'email' => $user->email,
            'profile_picture' => UploadedFile::fake()->image('profile.png'),
        ])->assertRedirect('/profile');

        $this->assertNotNull($user->fresh()->profile_picture_path);
        Storage::disk('public')->assertExists($user->fresh()->profile_picture_path);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrors('password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
