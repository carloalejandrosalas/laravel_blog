<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'email',
    'user_id',
    'token',
    'expires_at',
])]
class VerifyEmailToken extends Model
{
    // Deactivate the updated_at timestamp.
    const UPDATED_AT = null;
}
