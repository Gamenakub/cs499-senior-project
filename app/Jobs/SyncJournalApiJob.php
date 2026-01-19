<?php
namespace App\Jobs;

use App\Models\JournalApi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncJournalApiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 3600; // 1 ชม.
    public int $tries = 3;

    public function __construct(
        public int $journalApiId
    ) {}

    public function handle(): void
    {
        $journalApi = JournalApi::findOrFail($this->journalApiId);
        Log::info('UPDATE STATUS', [
            'id' => $journalApi->id,
            'before' => $journalApi->sync_status,
        ]);

        $journalApi->update(['sync_status' => 'running']);

        try {
            $records = $this->fetchRecords($journalApi);

            Http::post(
                config('services.ai.url') . '/analyze',
                $records
            );

            $journalApi->update(['sync_status' => 'done']);

        } catch (Throwable $e) {
            Log::error('Journal sync failed', [
                'journal_api_id' => $journalApi->id,
                'error' => $e->getMessage(),
            ]);

            $journalApi->update(['sync_status' => 'error']);

            throw $e;
        }
    }

    private function fetchRecords(JournalApi $journalApi): array
    {
        $baseUrl = $journalApi->endpoint;
        $setName = $journalApi->query_parameter;

        $records = [];
        $resumptionToken = null;

        $headers = [
            'User-Agent' => 'Academic-RAG-Bot/1.0 (research use)',
        ];

        do {
            $params = $resumptionToken
                ? [
                    'verb' => 'ListRecords',
                    'resumptionToken' => $resumptionToken,
                ]
                : [
                    'verb' => 'ListRecords',
                    'metadataPrefix' => 'oai_dc',
                    'set' => $setName,
                ];

            $response = Http::withHeaders($headers)
                ->timeout(120)
                ->get($baseUrl, $params);

            if (! $response->successful()) {
                throw new \RuntimeException('Failed to fetch OAI records');
            }

            $xml = preg_replace(
                '/[\x00-\x08\x0B\x0C\x0E-\x1F]/',
                '',
                $response->body()
            );

            $root = simplexml_load_string($xml, null, LIBXML_NOCDATA);
            if (! $root) {
                throw new \RuntimeException('Invalid XML');
            }

            $oaiNs = ($root->getNamespaces(true))[''] ?? null;
            if (! $oaiNs) {
                throw new \RuntimeException('OAI namespace missing');
            }

            $listRecords = $root->children($oaiNs)->ListRecords;
            if (! $listRecords) {
                break;
            }

            foreach ($listRecords->children($oaiNs)->record as $record) {
                $header = $record->children($oaiNs)->header;
                if ($header && (string) $header['status'] === 'deleted') {
                    continue;
                }

                $metadata = $record->children($oaiNs)->metadata ?? null;
                if (! $metadata) {
                    continue;
                }

                $oaiDc = $metadata->children('http://www.openarchives.org/OAI/2.0/oai_dc/');
                if (! isset($oaiDc->dc)) {
                    continue;
                }

                $dc = $oaiDc->dc;

                $records[] = $this->extractDcFields($dc);

            }

            $token = $listRecords->resumptionToken;
            $resumptionToken = trim((string) $token) ?: null;

            usleep(7_000_000);

        } while ($resumptionToken);

        return $records;
    }

    private function extractDcFields(\SimpleXMLElement $dc): array
    {
        $dc->registerXPathNamespace('dc', 'http://purl.org/dc/elements/1.1/');
        $get = fn ($tag) => array_map('strval', $dc->xpath("dc:$tag") ?: []);

        return [
            'title'       => $get('title'),
            'description' => $get('description'),
            'publisher'   => $get('publisher'),
            'date'        => $get('date'),
            'language'    => $get('language'),
            'format'      => $get('format'),
            'creator'     => $get('creator'),
            'subject'     => $get('subject'),
            'type'        => $get('type'),
            'identifier'  => $get('identifier'),
            'source'      => $get('source'),
            'relation'    => $get('relation'),
        ];
    }
}

