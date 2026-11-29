<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'username', 'email', 'password', 'profile_picture_path'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if (is_string($user->username) && trim($user->username) !== '') {
                $user->username = Str::lower(trim($user->username));

                return;
            }

            $baseUsername = Str::of($user->name)
                ->lower()
                ->replaceMatches('/[^a-z0-9]+/', '_')
                ->trim('_')
                ->value();
            $baseUsername = Str::substr($baseUsername !== '' ? $baseUsername : 'user', 0, 32);
            $username = $baseUsername;
            $suffix = 1;

            while (static::query()->where('username', $username)->exists()) {
                $suffixText = '_'.$suffix++;
                $username = Str::substr($baseUsername, 0, 32 - Str::length($suffixText)).$suffixText;
            }

            $user->username = $username;
        });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        $adminEmails = array_values(array_filter(
            array_merge(
                config('clinicore.filament_admin_emails', []),
                [config('clinicore.filament_admin_email')],
            ),
            static fn ($email): bool => is_string($email) && trim($email) !== '',
        ));
        $adminEmails = array_map(
            static fn (string $email): string => Str::lower(trim($email)),
            $adminEmails,
        );

        return $panel->getId() === 'admin'
            && in_array(Str::lower(trim($this->email)), $adminEmails, true);
    }

    public function gameAttempts(): HasMany
    {
        return $this->hasMany(GameAttempt::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
