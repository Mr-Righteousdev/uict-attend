<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\LectureSession;
use App\Models\Programme;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasRoles;
    use InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];





    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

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
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Programmes this user coordinates
    public function programmes(): BelongsToMany
    {
        return $this->belongsToMany(Programme::class, 'coordinator_programmes');
    }

    // Sessions this user recorded
    public function recordedSessions(): HasMany
    {
        return $this->hasMany(LectureSession::class, 'coordinator_id');
    }

    // Add this method inside the class:
public function registerMediaCollections(): void
{
    $this->addMediaCollection('avatar')
        ->singleFile()                          // Only one avatar at a time — replaces old one
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
        ->useDisk('public');
}

public function registerMediaConversions(?Media $media = null): void
{
    $this->addMediaConversion('thumb')
        ->width(100)
        ->height(100)
        ->sharpen(5)
        ->nonQueued();                          // Run synchronously — no queue needed for avatars
}

// Convenience accessor — use anywhere in blade/components
// Usage: auth()->user()->avatar_url
public function getAvatarUrlAttribute(): ?string
{
    return $this->getFirstMediaUrl('avatar', 'thumb') ?: null;
}
}
