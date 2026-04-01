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
                    'name_en' => null,
                    'name_th' => null,
                    'order' => $order,
                ];
            }

            if ($a['language'] === 'en') {
                $grouped[$order]['name_en'] = $a['name'];
            } else {
                $grouped[$order]['name_th'] = $a['name'];
            }
        }

        ksort($grouped);
        $authors = array_values($grouped);

        return [
            // 🔹 flatten journal
            'journal_id' => $article['journal']['id'] ?? null,
            'journal_name_th' => $article['journal']['name_th'] ?? null,
            'journal_name_en' => $article['journal']['name_en'] ?? null,

            'issue_id' => $article['issue']['id'] ?? null,
            'issue_name_th' => $article['issue']['name_th'] ?? null,
            'issue_name_en' => $article['issue']['name_en'] ?? null,

            'article_id' => $article['article_id'] ?? $article['id'] ?? null,

            'title_en' => $article['title_en'] ?? ($article['title']['en'] ?? null),
            'title_th' => $article['title_th'] ?? ($article['title']['th'] ?? null),

            'abstract_en' => $article['abstract_en'] ?? ($article['abstract']['en'] ?? null),
            'abstract_th' => $article['abstract_th'] ?? ($article['abstract']['th'] ?? null),

            'authors' => array_map(function ($a) {
                return json_encode($a, JSON_UNESCAPED_UNICODE);
            }, $authors),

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
