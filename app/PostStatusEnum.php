<?php

declare(strict_types=1);

namespace App;

enum PostStatusEnum: string
{
    //
    case DRAFT = 'DRAFT';
    case PUBLISHED = 'PUBLISHED';
    case ARCHIVED = 'ARCHIVED';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
