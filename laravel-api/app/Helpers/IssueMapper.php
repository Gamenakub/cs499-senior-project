<?php

namespace App\Helpers;

class IssueMapper
{
    public static function map(array $issue): array
    {
        return [
            'id' => $issue['id'] ?? null,

            'name' => [
                'th' => $issue['name_th'] ?? null,
                'en' => $issue['name_en'] ?? null,
            ],

            'articles_count' => $issue['articles_count'] ?? 0,
        ];
    }
}
