<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $casts = [
        'email_notifications' => 'boolean',
        'newsletter' => 'boolean',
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
        ];
    }

    protected function verifyEmailTokens()
    {
        return $this->hasOne(VerifyEmailToken::class);
    }

    /**
     * Get the posts saved by the user.
     */
    public function savedPosts(): HasMany
    {
        return $this->hasMany(SavedPost::class, 'user_id');
    }

    /**
     * Get the posts liked by the user.
     */
    public function likedPosts(): HasMany
    {
        return $this->hasMany(Likeable::class, 'user_id')
            ->where('likeable_type', Post::class)
            ->with('likeable');
    }
}
