<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'post_id',
])]
class SavedPost extends Model
{
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
