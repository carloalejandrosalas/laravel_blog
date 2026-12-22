<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifyEmailToken extends Model
{
    // Deactivate the updated_at timestamp.
    const UPDATED_AT = null;

    protected $fillable = [
        'email',
        'user_id',
        'token',
        'expires_at',
    ];
}
