<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\VisitorPostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'visitor_key',
    'post_id',
])]
#[Table(name: 'visitors_posts')]
class VisitorPost extends Model
{
    /** @use HasFactory<VisitorPostFactory> */
    use HasFactory;

    public function visitor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
