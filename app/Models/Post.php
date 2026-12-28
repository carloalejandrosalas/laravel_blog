<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'slug',
        'tags',
        'status',
        'sample_description',
    ];

    protected $casts = [
        'tags' => 'json',
    ];

    protected $dates = [
        'deleted_at',
    ];

    public function getIsLikedAttribute()
    {
        if (Auth::check()) {
            return $this->likes()->where('user_id', Auth::id())->exists();
        }

        return false;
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
}
