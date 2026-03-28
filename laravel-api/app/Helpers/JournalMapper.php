<?php

namespace App\Helpers;

class JournalMapper
{
    public static function map(array $journal): array
    {
        return [
            'id' => $journal['id'] ?? null,

            'name' => [
                'th' => $journal['name_th'] ?? null,
                'en' => $journal['name_en'] ?? null,
            ],
        ];
    }
}
