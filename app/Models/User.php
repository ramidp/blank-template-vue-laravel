<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Panel roles (only for users with is_admin = true).
     * admin: everything. editor: content, blog, SEO per page and leads; no Settings.
     */
    public const ROLE_ADMIN = 'admin';

    public const ROLE_EDITOR = 'editor';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin (full access)',
        self::ROLE_EDITOR => 'Editor (content and leads)',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $attributes = [
        'role' => self::ROLE_ADMIN,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'messages_seen_at' => 'datetime',
            'subscribers_seen_at' => 'datetime',
        ];
    }

    /**
     * Only panel users enter the Filament panel, even when the public site has registration.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_admin;
    }

    /**
     * Full access to the panel: settings, users, redirects, tracking and keys.
     */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin && $this->role !== self::ROLE_EDITOR;
    }
}
