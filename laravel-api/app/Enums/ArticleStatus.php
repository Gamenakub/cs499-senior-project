<?php

namespace App\Enums;

enum ArticleStatus: string
{
    case INCLUDE = 'include';
    case EXCLUDE = 'exclude';

    public function label(): string
    {
        return match ($this) {
            self::INCLUDE => 'Include',
            self::EXCLUDE => 'Exclude',
        };
    }
}
