<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasDefaultAttributes;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasDefaultAttributes;

    protected $fillable = [
        'visitor_key',
        'expires_at',
    ];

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
