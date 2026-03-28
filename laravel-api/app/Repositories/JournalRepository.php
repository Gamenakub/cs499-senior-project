<?php

namespace App\Repositories;

use Laudis\Neo4j\ClientBuilder;

class JournalRepository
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

    public function getAll($limit = 10, $skip = 0)
    {
        return $this->client->run('
            MATCH (j:Journal)

            OPTIONAL MATCH (j)-[:hasIssue]->(i:Issue)
            WITH j, count(DISTINCT i) as volumes_count

            OPTIONAL MATCH (j)-[:hasIssue]->(:Issue)-[:containsArticle]->(a:Article)
            WHERE a.sync_status = "saved"

            WITH j, volumes_count, count(a) as articles_count

            RETURN j, volumes_count, articles_count
            ORDER BY j.name
            SKIP $skip
            LIMIT $limit
        ', compact('limit', 'skip'));
    }

    public function getStats()
    {
        return $this->client->run('
            MATCH (a:Article)
            WHERE a.sync_status = "saved"

            RETURN
                count(a) as total,
                sum(CASE WHEN a.status = "include" THEN 1 ELSE 0 END) as included,
                sum(CASE WHEN a.status = "exclude" THEN 1 ELSE 0 END) as excluded
        ')->first();
    }

    public function findWithVolumes($journalId)
    {
        return $this->client->run('
        MATCH (j:Journal {id: $id})

        OPTIONAL MATCH (j)-[:hasIssue]->(i:Issue)
        OPTIONAL MATCH (i)-[:containsArticle]->(a:Article)
        WHERE a.sync_status = "saved"

        WITH j, i, count(a) as articles_count
        ORDER BY i.name

        RETURN j,
        collect({
            id: i.id,
            name_th: i.name_th,
            name_en: i.name_en,
            articles_count: articles_count
        }) as volumes
    ', ['id' => $journalId])->first();
    }
}
