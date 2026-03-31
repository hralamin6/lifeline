<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
#[Fillable(['name', 'email', 'password', 'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, HasMedia
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, InteractsWithMedia;
 public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile')->singleFile()->registerMediaConversions(function (?Media $media = null) {
            $this->addMediaConversion('thumb')->quality('10')->nonQueued();
        });

        $this->addMediaCollection('banner')->singleFile()->registerMediaConversions(function (?Media $media = null) {
            $this->addMediaConversion('thumb')->quality('10')->nonQueued();
        });
    }

    public function getAvatarUrlAttribute(): string
    {
        // Spatie's getFirstMediaUrl is highly optimized and S3-compatible. 
        // We avoid file_exists() because it adds slow Disk I/O operations and breaks on cloud storage (like Amazon S3).
        if ($url = $this->getFirstMediaUrl('profile', 'thumb')) {
            return $url;
        }

        // Fallback to beautiful external avatar generator
        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=random';
    }

    public function getBannerUrlAttribute(): ?string
    {
        if ($url = $this->getFirstMediaUrl('banner')) {
            return $url;
        }

        return null;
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
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Determine if the user has two-factor authentication enabled and confirmed.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }

    /**
     * Determine if the user has started 2FA setup (secret exists but not yet confirmed).
     */
    public function twoFactorConfirmed(): bool
    {
        return $this->hasTwoFactorEnabled();
    }

    /**
     * Generate a fresh set of 8 recovery codes and persist them to the database.
     *
     * @return array<int, string>
     */
    public function generateRecoveryCodes(): array
    {
        $codes = collect(range(1, 8))->map(fn () => strtoupper(Str::random(4)).'-'.strtoupper(Str::random(4)))->all();

        $this->forceFill(['two_factor_recovery_codes' => $codes])->save();

        return $codes;
    }

    /**
     * Attempt to use a recovery code. Returns true and removes the code if valid, false otherwise.
     */
    public function useRecoveryCode(string $code): bool
    {
        $code = strtoupper(trim($code));
        $codes = $this->two_factor_recovery_codes ?? [];

        $matched = array_search($code, $codes, strict: true);

        if ($matched === false) {
            return false;
        }

        unset($codes[$matched]);

        $this->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();

        return true;
    }
}
