<?php

namespace App\Models;

use Database\Factories\VisitorPostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorPost extends Model
{
    /** @use HasFactory<VisitorPostFactory> */
    use HasFactory;

    protected $table = 'visitors_posts';

    public function visitor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
