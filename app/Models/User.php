<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'title',
        'specialty',
        'academic_degree',
        'experience_years',
        'doctor_quote',
        'modalities',
        'books',
        'bio',
        'email',
        'phone',
        'whatsapp',
        'clinic_address',
        'session_price',
        'avatar_url',
        'signature_url',
        'social_facebook',
        'social_instagram',
        'social_linkedin',
        'password',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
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
            'is_admin' => 'boolean',
            'session_price' => 'decimal:2',
            'experience_years' => 'integer',
            'modalities' => 'array',
            'books' => 'array',
        ];
    }

    /**
     * Determine whether the user can access the given Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Allow access only to admins / doctor
        return (bool) $this->is_admin;
    }

    /**
     * Filament User Avatar URL
     */
    public function getFilamentAvatarUrl(): ?string
    {
        if ($this->avatar_url) {
            if (str_starts_with($this->avatar_url, 'http://') || str_starts_with($this->avatar_url, 'https://')) {
                return $this->avatar_url;
            }
            if (str_starts_with($this->avatar_url, '/') || str_starts_with($this->avatar_url, 'images/')) {
                return '/' . ltrim($this->avatar_url, '/');
            }
            return '/storage/' . ltrim($this->avatar_url, '/');
        }

        return null;
    }
}
