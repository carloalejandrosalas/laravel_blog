<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'tags' => 'array',
    ];

    protected $dates = [
        'deleted_at',
    ];

    public function visitors()
    {
        return $this->hasMany(VisitorPost::class, 'post_id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class, 'post_id');
    }
}
