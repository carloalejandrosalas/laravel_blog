<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Likeable extends Model
{
    //
    protected $table = 'likeables';

    protected $fillable = ['user_id'];

    public function likeable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function post()
    {
        return $this->morphTo(null, 'likeable_type', 'likeable_id');
    }
}
