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

    public function upsert(array $data)
    {
        $this->client->run('
            MERGE (a:Article {article_id: $article_id})
            SET a += $data
        ', [
            'article_id' => $data['article_id'],
            'data' => $data
        ]);
    }

    public function toggleStatus($id)
    {
        $this->client->run('
        MATCH (a:Article {article_id: $id})
        SET a.status =
            CASE
                WHEN a.status = "include" THEN "exclude"
                ELSE "include"
            END
    ', ['id' => $id]);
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
    public function getAll($limit)
    {
        return $this->client->run('
        MATCH (a:Article)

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
            RETURN a
            ORDER BY a.published_at DESC
        ', ['status' => $status]);
    }

    public function getByVolume($journal, $volume)
    {
        return $this->client->run('
        MATCH (j:Journal {id: $journal})
              -[:hasIssue]->(i:Issue {id: $volume})
              -[:containsArticle]->(a:Article)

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
