<?php

namespace App\Helpers;

class ArticleMapper
{
    public static function map(array $article): array
    {
        $grouped = [];

        foreach ($article['authors'] ?? [] as $a) {
            if (!$a || !isset($a['order'])) continue;

            $order = $a['order'];

            if (!isset($grouped[$order])) {
                $grouped[$order] = [
                    'id' => $a['id'],
                    'name' => [
                        'en' => null,
                        'th' => null,
                    ],
                    'order' => $order,
                ];
            }

            if ($a['language'] === 'en') {
                $grouped[$order]['name']['en'] = $a['name'];
            } else {
                $grouped[$order]['name']['th'] = $a['name'];
            }
        }

        ksort($grouped);
        $authors = array_values($grouped);

        return [
            // 🔹 journal (encapsulate)
            'journal' => [
                'id' => $article['journal']['id'] ?? null,
                'name' => [
                    'th' => $article['journal']['name_th'] ?? null,
                    'en' => $article['journal']['name_en'] ?? null,
                ],
            ],

            'issue' => [
                'id' => $article['issue']['id'] ?? null,
                'name' => [
                    'th' => $article['issue']['name_th'] ?? null,
                    'en' => $article['issue']['name_en'] ?? null,
                ],
            ],

            'article_id' => $article['article_id'] ?? $article['id'] ?? null,

            'title' => [
                'en' => $article['title_en'] ?? ($article['title']['en'] ?? null),
                'th' => $article['title_th'] ?? ($article['title']['th'] ?? null),
            ],

            'abstract' => [
                'en' => $article['abstract_en'] ?? ($article['abstract']['en'] ?? null),
                'th' => $article['abstract_th'] ?? ($article['abstract']['th'] ?? null),
            ],

            'authors' => $authors,

            'keywords' => $article['keywords'] ?? [],

            'doi' => $article['doi'] ?? null,
            'article_url' => $article['article_url'] ?? null,

            'status' => $article['status'] ?? null,

            'published_at' => $article['published_at'] ?? null,
            'full_paper_url' => $article['paper_url'] ?? $article['full_paper_url'] ?? null,

            'sync_status' => $article['sync_status'] ?? 'pending',
        ];
    }
}
