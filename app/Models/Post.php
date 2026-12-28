<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Fillable([
    'user_id',
    'title',
    'content',
    'slug',
    'tags',
    'status',
    'sample_description',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    use SoftDeletes;

    protected function isLiked(): Attribute
    {
        return Attribute::make(get: function () {
            if (Auth::check()) {
                return $this->likes()->where('user_id', Auth::id())->exists();
            }

            return false;
        });
    }

    public function visitors()
    {
        return $this->hasMany(VisitorPost::class, 'post_id');
    }

    public function saved_posts()
    {
        return $this->hasMany(SavedPost::class, 'post_id');
    }

    public function likes(): MorphMany
    {
        return $this->morphMany(Likeable::class, 'likeable');
    }

    public function isSaved()
    {
        return $this->saved_posts()->where('user_id', Auth::id())->exists();
    }

    protected function casts(): array
    {
        return [
            'tags' => 'json', 'deleted_at' => 'datetime',
        ];
    }
}
