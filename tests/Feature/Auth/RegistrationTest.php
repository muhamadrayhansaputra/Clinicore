<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_login_page_displays_registration_success_message(): void
    {
        $this->withSession([
            'status' => 'Akun berhasil dibuat. Silakan masuk dengan username dan password Anda.',
        ])->get('/login')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Auth/Login')
                ->where('status', 'Akun berhasil dibuat. Silakan masuk dengan username dan password Anda.'));
    }

    public function test_new_users_can_register(): void
    {
        Storage::fake('public');

        $response = $this->post('/register', [
            'username' => 'TestUser',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'profile_picture' => UploadedFile::fake()->image('profile.png'),
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Akun berhasil dibuat. Silakan masuk dengan username dan password Anda.');
        $this->assertDatabaseHas('users', [
            'username' => 'testuser',
            'email' => 'test@example.com',
        ]);
        $user = User::query()->where('email', 'test@example.com')->firstOrFail();
        Storage::disk('public')->assertExists($user->profile_picture_path);
    }

    public function test_new_users_can_register_without_a_profile_picture(): void
    {
        $response = $this->post('/register', [
            'username' => 'new_player',
            'email' => 'new-player@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Akun berhasil dibuat. Silakan masuk dengan username dan password Anda.');
        $this->assertDatabaseHas('users', [
            'username' => 'new_player',
            'email' => 'new-player@example.com',
            'profile_picture_path' => null,
        ]);
    }

    public function test_registration_rejects_spaces_in_username_with_indonesian_message(): void
    {
        $this->app->setLocale('id');

        $response = $this->post('/register', [
            'username' => 'new player',
            'email' => 'new-player@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors([
            'username' => 'Kolom username hanya boleh berisi huruf (a-z), angka, tanda hubung (-), dan garis bawah (_), tanpa spasi.',
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'new-player@example.com']);
    }

    public function test_new_users_can_log_in_after_registration(): void
    {
        $this->post('/register', [
            'username' => 'new_player',
            'email' => 'new-player@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('login'));

        $response = $this->post('/login', [
            'username' => 'new_player',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs(User::query()->where('username', 'new_player')->firstOrFail());
        $response->assertRedirect(route('profile.edit', absolute: false));
    }

    public function test_registration_redirects_to_login_when_the_admin_guard_is_authenticated(): void
    {
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $this->actingAs($admin, 'admin');

        $response = $this->post('/register', [
            'username' => 'new_player',
            'email' => 'new-player@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', ['username' => 'new_player']);
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertGuest('web');

        $this->get(route('login'))->assertOk();
    }
}
