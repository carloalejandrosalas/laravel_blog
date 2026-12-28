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
}
