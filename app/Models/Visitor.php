<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasDefaultAttributes;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'visitor_key',
    'expires_at',
])]
class Visitor extends Model
{
    use HasDefaultAttributes;

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    protected function defaults(): array
    {
        return [
            'expires_at' => now()->addDays(30)->toDateTimeString(),
        ];
    }
}
