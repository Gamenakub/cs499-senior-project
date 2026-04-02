<?php

namespace App\Repositories;

use Laudis\Neo4j\ClientBuilder;

class ArticleRepository
{
    protected $client;

    public function __construct()
    {
        $this->client = ClientBuilder::create()
            ->withDriver(
                'bolt',
                sprintf(
                    'bolt://%s:%s@%s:%s',
                    env('NEO4J_USERNAME'),
                    env('NEO4J_PASSWORD'),
                    env('NEO4J_HOST'),
                    env('NEO4J_PORT')
                )
            )
            ->build();
    }
    public function bulkUpdateStatus(array $rows)
    {
        try {
            return $this->client->run('
            UNWIND $rows AS row
            MATCH (a:Article {article_id: row.article_id})
            SET
                a.status = row.status,
                a.sync_status = "saved"
        ', [
                'rows' => $rows
            ]);
        } catch (\Throwable $e) {
            logger('NEO4J BULK UPDATE ERROR', [
                'error' => $e->getMessage(),
                'rows' => $rows
            ]);

            throw $e;
        }
    }

    private function mapAuthors(array $data): array
    {
        $authors = [];

        $en = $data['authors_en'] ?? [];
        $th = $data['authors_th'] ?? [];

        $max = max(count($en), count($th));

        for ($i = 0; $i < $max; $i++) {
            $order = $i + 1;

            if (!empty($en[$i])) {
                $authors[] = [
                    'name' => $this->normalizeAuthor($en[$i]),
                    'language' => 'en',
                    'order' => $order
                ];
            }

            if (!empty($th[$i])) {
                $authors[] = [
                    'name' => $this->normalizeAuthor($th[$i]),
                    'language' => 'th',
                    'order' => $order
                ];
            }
        }

        return $authors;
    }

    public function findExistingUrls(array $urls): array
    {
        $result = $this->client->run('
        MATCH (a:Article)
        WHERE a.article_url IN $urls
        RETURN a.article_url AS url
    ', ['urls' => $urls]);

        return collect($result->toArray())
        ->map(fn($r) => $r['url'] ?? null)
            ->filter()
            ->values()
            ->all();
    }
    public function upsert(array $data)
    {
        $data = $this->flattenProperties($data);
        try {
            $this->client->run('
            MERGE (a:Article {article_id: $article_id})
            SET a += $data

            MERGE (j:Journal {name: $journal})
            ON CREATE SET j.id = randomUUID()
            SET j.name_en = $journal_en,
                j.name_th = $journal_th

            MERGE (i:Issue {name: $issue})
            ON CREATE SET i.id = randomUUID()
            SET i.name_en = $issue_en,
                i.name_th = $issue_th

            MERGE (j)-[:hasIssue]->(i)
            MERGE (i)-[:containsArticle]->(a)

            // ===== Authors =====
            WITH a, $authors AS authors, $published_at AS published_at
            UNWIND authors AS author

            MERGE (au:Author {name: author.name, language: author.language})
            ON CREATE SET au.id = randomUUID()

            MERGE (au)-[r:writes]->(a)
            SET r.order = author.order

            // ===== Year =====
            WITH a, published_at
            WHERE published_at IS NOT NULL

            WITH a, substring(published_at, 0, 4) AS year

            MERGE (y:Year {value: year})
            MERGE (y)-[:publicationYearOf]->(a)
            ', [
                'article_id' => $data['article_id'],
                'data' => $data,

                'journal' => $data['journal_en'] ?? $data['journal_th'] ?? null,
                'journal_en' => $data['journal_en'] ?? null,
                'journal_th' => $data['journal_th'] ?? null,

                'issue' => $data['issue_en'] ?? $data['issue_th'] ?? null,
                'issue_en' => $data['issue_en'] ?? null,
                'issue_th' => $data['issue_th'] ?? null,

                'authors' => $this->mapAuthors($data),

                'published_at' => $data['published_at'] ?? null,
            ]);
        } catch (\Throwable $e) {
            logger('NEO4J ERROR', ['error' => $e->getMessage()]);
        }

    }

    private function normalizeAuthor(string $name): string
    {
        $name = trim($name);

        if (str_contains($name, ',')) {
            $parts = array_map('trim', explode(',', $name));

            if (count($parts) === 2) {
                [$last, $first] = $parts;
                $name = $first . ' ' . $last;
            }
        }

        return preg_replace('/\s+/', ' ', $name);
    }

    private function flattenProperties(array $data): array
    {
        $flat = [];

        foreach ($data as $key => $value) {

            if (is_array($value) && $this->isAssoc($value)) {
                foreach ($value as $subKey => $subValue) {
                    $flat[$key . '_' . $subKey] = $subValue;
                }
            }
            elseif (is_array($value)) {
                $flat[$key] = $value;
            }
            else {
                $flat[$key] = $value;
            }
        }

        return $flat;
    }

    private function isAssoc(array $arr): bool
    {
        return array_keys($arr) !== range(0, count($arr) - 1);
    }

    public function updateSyncStatusById($id, $status)
    {
        $this->client->run('
            MATCH (a:Article {article_id: $id})
            SET a.sync_status = $status
        ', compact('id', 'status'));
    }

    public function toggleStatus($id)
    {
        $result = $this->client->run('
        MATCH (a:Article {article_id: $id})
        SET a.status =
            CASE
                WHEN a.status = "include" THEN "exclude"
                ELSE "include"
            END
        RETURN a.status AS status
    ', ['id' => $id]);

        return $result->first()->get('status');
    }

    public function findById($id)
    {
        $result = $this->client->run('
        MATCH (a:Article {article_id: $id})

        OPTIONAL MATCH (a)<-[r:writes]-(au:Author)
        OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)
        OPTIONAL MATCH (j:Journal)-[:hasIssue]->(i)

        RETURN a,
        i.id AS issue_id,
        i.name_th AS issue_name_th,
        i.name_en AS issue_name_en,

        j.id AS journal_id,
        j.name_th AS journal_name_th,
        j.name_en AS journal_name_en,

        collect({
            id: au.id,
            name: au.name,
            language: au.language,
            order: r.order
        }) as authors
    ', ['id' => $id]);

        if ($result->count() === 0) {
            return null;
        }

        return $result->first();
    }

    public function findManyByIds(array $ids)
    {
        return $this->client->run('
        MATCH (a:Article)
        WHERE a.article_id IN $ids

        OPTIONAL MATCH (a)<-[r:writes]-(au:Author)
        OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)
        OPTIONAL MATCH (j:Journal)-[:hasIssue]->(i)

        WITH a,
        i.id AS issue_id,
        i.name_th AS issue_name_th,
        i.name_en AS issue_name_en,

        j.id AS journal_id,
        j.name_th AS journal_name_th,
        j.name_en AS journal_name_en,

        collect({
            id: au.id,
            name: au.name,
            language: au.language,
            order: r.order
        }) as authors

        RETURN a,
        issue_id, issue_name_th, issue_name_en,
        journal_id, journal_name_th, journal_name_en,
        authors

        ORDER BY a.published_at DESC
    ', ['ids' => $ids]);
    }

    public function getAll($limit)
    {
        return $this->client->run('
        MATCH (a:Article)

        OPTIONAL MATCH (a)<-[r:writes]-(au:Author)
        OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)
        OPTIONAL MATCH (i)<-[:hasIssue]-(j:Journal)

        WITH a,

        i.id AS issue_id,
        i.name_th AS issue_name_th,
        i.name_en AS issue_name_en,

        j.id AS journal_id,
        j.name_th AS journal_name_th,
        j.name_en AS journal_name_en,

        collect({
            id: au.id,
            name: au.name,
            language: au.language,
            order: r.order
        }) as authors

        RETURN a,
        issue_id, issue_name_th, issue_name_en,
        journal_id, journal_name_th, journal_name_en,
        authors

        ORDER BY a.published_at DESC
        LIMIT $limit
    ', ['limit' => $limit]);
    }

    public function updateStatus($id, $status)
    {
        $this->client->run('
            MATCH (a:Article {article_id: $id})
            SET a.status = $status
        ', compact('id', 'status'));
    }

    public function delete($id)
    {
        $this->client->run('
            MATCH (a:Article {article_id: $id})
            DETACH DELETE a
        ', ['id' => $id]);
    }

    public function updateSyncStatus($from, $to)
    {
        $this->client->run('
            MATCH (a:Article)
            WHERE a.sync_status = $from
            SET a.sync_status = $to
        ', compact('from', 'to'));
    }

    public function getBySyncStatus($status)
    {
        return $this->client->run('
        MATCH (a:Article)
        WHERE a.sync_status = $status

        OPTIONAL MATCH (a)<-[r:writes]-(au:Author)
        OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)
        OPTIONAL MATCH (i)<-[:hasIssue]-(j:Journal)

        WITH a,
        i.id AS issue_id,
        i.name_th AS issue_name_th,
        i.name_en AS issue_name_en,

        j.id AS journal_id,
        j.name_th AS journal_name_th,
        j.name_en AS journal_name_en,

        collect({
            id: au.id,
            name: au.name,
            language: au.language,
            order: r.order
        }) as authors

        RETURN a,
        issue_id, issue_name_th, issue_name_en,
        journal_id, journal_name_th, journal_name_en,
        authors

        ORDER BY a.published_at DESC
    ', ['status' => $status]);
    }

    public function getByVolume($journal, $volume)
    {
        return $this->client->run('
        MATCH (i:Issue {id: $volume})
        MATCH (j:Journal {id: $journal})

        OPTIONAL MATCH (j)-[:hasIssue]->(i)
        OPTIONAL MATCH (i)-[:containsArticle]->(a)
        OPTIONAL MATCH (a)<-[r:writes]-(au:Author)

        WITH a,

        i.id AS issue_id,
        i.name_th AS issue_name_th,
        i.name_en AS issue_name_en,

        j.id AS journal_id,
        j.name_th AS journal_name_th,
        j.name_en AS journal_name_en,

        collect({
            id: au.id,
            name: au.name,
            language: au.language,
            order: r.order
        }) as authors

        RETURN a,
        issue_id, issue_name_th, issue_name_en,
        journal_id, journal_name_th, journal_name_en,
        authors

        ORDER BY a.published_at DESC
    ', compact('journal', 'volume'));


    }
}
