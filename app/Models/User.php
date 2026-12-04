<?php

declare(strict_types=1);

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if (blank($user->slug) && filled($user->name)) {
                $base = Str::slug($user->name);
                $slug = $base !== '' ? $base : 'author';
                $candidate = $slug;
                $suffix = 1;

                while (static::query()->where('slug', $candidate)->exists()) {
                    $candidate = "{$slug}-{$suffix}";
                    $suffix++;
                }

                $user->slug = $candidate;
            }
        });
    }

    /**
     * Only admin role users can access the Filament admin panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'email',
        'password',
        'role',
        'editorial_role',
        'avatar_url',
        'bio',
        'website_url',
        'github_url',
        'x_url',
        'payout_details',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'payout_details' => 'array',
        ];
    }

    // ─── Role Helpers ────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCreator(): bool
    {
        return $this->role === 'creator';
    }

    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }

    public function authorUrl(): ?string
    {
        if (blank($this->slug)) {
            return null;
        }

        return route('authors.show', $this->slug);
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function upvotes(): HasMany
    {
        return $this->hasMany(Upvote::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
