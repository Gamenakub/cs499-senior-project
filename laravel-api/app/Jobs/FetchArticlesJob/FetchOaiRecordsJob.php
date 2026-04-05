<?php

namespace App\Jobs\FetchArticlesJob;

use App\Events\SyncProgressUpdated;
use App\Models\JournalApi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class FetchOaiRecordsJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public function __construct(public int $journalApiId) {}

    public function handle()
    {
        broadcast(new SyncProgressUpdated(
            $this->journalApiId,
            'fetching',
            0,
            'กำลังดึงข้อมูลจาก OAI'
        ));

        Cache::put("sync_stage_{$this->journalApiId}", 'fetching', now()->addMinutes(30));
        Cache::put("sync_message_{$this->journalApiId}", 'กำลังดึงข้อมูลจาก OAI', now()->addMinutes(30));
        $journalApi = JournalApi::findOrFail($this->journalApiId);

        $records = [];
        $resumptionToken = null;

        do {
            $params = $resumptionToken
                ? ['verb' => 'ListRecords', 'resumptionToken' => $resumptionToken]
                : [
                    'verb' => 'ListRecords',
                    'metadataPrefix' => 'oai_dc',
                    'set' => $journalApi->query_parameter,
                ];

            $response = Http::timeout(120)->get($journalApi->endpoint, $params);

            if (!$response->successful()) continue;

            $xmlString = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $response->body());
            $xmlString = preg_replace('/&(?!amp;|lt;|gt;|quot;|apos;)/', '&amp;', $xmlString);

            libxml_use_internal_errors(true);
            $root = simplexml_load_string($xmlString, null, LIBXML_NOCDATA);

            if (!$root) continue;

            $namespaces = $root->getNamespaces(true);
            $oai = $namespaces[''] ?? null;

            if (!$oai) continue;

            $listRecords = $root->children($oai)->ListRecords;
            if (!$listRecords) break;

            foreach ($listRecords->children($oai)->record as $record) {

                $header = $record->children($oai)->header ?? null;
                if ($header && isset($header['status']) && (string)$header['status'] === 'deleted') {
                    continue;
                }

                $dc = $record->children($oai)->metadata
                    ?->children('http://www.openarchives.org/OAI/2.0/oai_dc/')
                    ->dc ?? null;

                if (!$dc) continue;

                $records[] = $record->asXML();
            }

            $token = $listRecords->resumptionToken ?? null;
            $resumptionToken = $token && trim((string)$token) !== ''
                ? trim((string)$token)
                : null;

        } while ($resumptionToken);

        Cache::put("sync_raw_{$journalApi->id}", $records, now()->addMinutes(30));
    }
}
