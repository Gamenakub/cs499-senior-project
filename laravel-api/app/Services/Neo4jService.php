<?php

namespace App\Services;

use App\Helpers\ArticleMapper;
use Laudis\Neo4j\ClientBuilder;

class Neo4jService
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

    public function upsertArticle(array $data)
    {
        $this->client->run(
            '
            MERGE (a:Article {article_id: $article_id})
            SET
                a.title_en = $title_en,
                a.title_th = $title_th,
                a.abstract_en = $abstract_en,
                a.abstract_th = $abstract_th,
                a.authors_en = $authors_en,
                a.authors_th = $authors_th,
                a.published_at = $published_at,
                a.subject = $subject,
                a.paper_url = $paper_url,
                a.article_url = $article_url,
                a.status = $status,
                a.sync_status = $sync_status
            ',
            $data
        );
    }

    public function findArticleById($id)
    {
        $result = $this->client->run(
            '
            MATCH (a:Article)
            WHERE a.article_id = $id

            OPTIONAL MATCH (a)<-[r:writes]-(au:Author)
            OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)

            RETURN
                a,
                i.id AS issue_id,
                collect({
                    id: au.id,
                    name: au.name,
                    language: au.language,
                    order: r.order
                }) as authors
            ORDER BY a.published_at DESC
    ',
            ['id' => $id]
        );

        if ($result->count() === 0) {
            return null;
        }

        $record = $result->first();

        if (!$record) return null;

        $article = $record->get('a')->getProperties()->toArray();

        $article['authors'] = $record->get('authors')->toArray();
        $article['issue_id'] = $record->get('issue_id');

        return ArticleMapper::map($article);
    }

    public function getArticles($limit = 10)
    {
        $result = $this->client->run(
            '
            MATCH (a:Article)

            OPTIONAL MATCH (a)<-[r:writes]-(au:Author)
            OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)

            WITH
                a,
                i.id AS issue_id,
                collect({
                    id: au.id,
                    name: au.name,
                    language: au.language,
                    order: r.order
                }) as authors

            RETURN a, issue_id, authors
            ORDER BY a.published_at DESC
            LIMIT $limit
    ',
            ['limit' => $limit]
        );

        return collect($result)->map(function ($r) {
            $article = $r->get('a')->getProperties()->toArray();

            $article['authors'] = $r->get('authors')->toArray();
            $article['issue_id'] = $r->get('issue_id');

            return ArticleMapper::map($article);
        });
    }

    public function updateArticleStatus($id, $status)
    {
        $this->client->run(
            '
            MATCH (a:Article {article_id: $id})
            SET a.status = $status
            ',
            [
                'id' => $id,
                'status' => $status
            ]
        );
    }

    public function deleteArticle($id)
    {
        $this->client->run(
            '
            MATCH (a:Article {article_id: $id})
            DETACH DELETE a
            ',
            ['id' => $id]
        );
    }

    public function updateSyncStatus($from, $to)
    {
        $this->client->run(
            '
            MATCH (a:Article)
            WHERE a.sync_status = $from
            SET a.sync_status = $to
            ',
            [
                'from' => $from,
                'to' => $to
            ]
        );
    }

    public function getArticlesBySyncStatus($status)
    {
        $result = $this->client->run(
            '
            MATCH (a:Article)
            WHERE a.sync_status = $status
            RETURN a
            ORDER BY a.published_at DESC
            ',
            ['status' => $status]
        );

        return collect($result)->map(fn($r) =>
        ArticleMapper::map($r->get('a')->getProperties()->toArray())
        );
    }

    public function getArticlesByVolume($journalId, $volumeId)
    {
        $result = $this->client->run(
            '
            MATCH (a:Article)
            WHERE a.journal_id = $journal AND a.volume_id = $volume
            RETURN a
            ORDER BY a.published_at DESC
            ',
            [
                'journal' => $journalId,
                'volume' => $volumeId
            ]
        );

        return collect($result)->map(fn($r) =>
        ArticleMapper::map($r->get('a')->getProperties()->toArray())
        );
    }
}
