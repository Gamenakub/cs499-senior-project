<?php

namespace App\Jobs\FetchArticlesJob;

use App\Events\SyncProgressUpdated;
use App\Models\JournalApi;
use App\Services\ArticleService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ProcessRecordsJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $journalApiId) {}

    /**
     * Execute the job.
     */
    public function handle(ArticleService $service)
    {
        broadcast(new SyncProgressUpdated(
            $this->journalApiId,
            'syncing',
            0,
            'กำลังทำความสะอาดข้อมูล'
        ));
        Cache::put("sync_stage_{$this->journalApiId}", 'syncing', now()->addMinutes(30));
        Cache::put("sync_message_{$this->journalApiId}", 'กำลังทำความสะอาดข้อมูล', now()->addMinutes(30));

        $journalApi = JournalApi::findOrFail($this->journalApiId);

        $raw = Cache::get("sync_raw_{$journalApi->id}", []);


        if (empty($raw)) {
            return;
        }

        $records = [];

        foreach ($raw as $i => $item) {

            if (!is_string($item) || trim($item) === '') continue;

            $xmlString = $this->cleanXml($item);

            libxml_use_internal_errors(true);

            $record = simplexml_load_string($xmlString, null, LIBXML_NOCDATA);

            if (!$record) {
                continue;
            }

            $metadata = $record->metadata ?? null;

            if (!$metadata) {
                continue;
            }

            $dc = $metadata->children('http://www.openarchives.org/OAI/2.0/oai_dc/')->dc ?? null;

            if (!$dc) {
                continue;
            }

            $dcFields = $this->extractDcFields($dc);

            $mapped = $this->mapToSchema($dcFields);

            $mapped['article_url'] =
                $mapped['article_url']
                ?? ($dcFields['identifier'][0] ?? null)
                ?? (string) Str::uuid();

            $records[] = $mapped;
        }

        $records = $service->filterDuplicateWithNeo4j($records);

        Cache::put("sync_processed_{$journalApi->id}", $records, now()->addHours(2));
        $hasRecords = !empty($records);

        Cache::put("sync_has_records_{$journalApi->id}", $hasRecords, now()->addMinutes(30));

    }

    private function cleanXml(string $xml): string
    {
        $xml = preg_replace('/<\?xml.*?\?>/i', '', $xml);
        $xml = preg_replace('/<\?xml-stylesheet.*?\?>/i', '', $xml);
        $xml = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $xml);
        $xml = preg_replace('/&(?!amp;|lt;|gt;|quot;|apos;)/', '&amp;', $xml);

        return trim($xml);
    }

    private function extractDcFields(\SimpleXMLElement $dc): array
    {
        $dc->registerXPathNamespace('dc', 'http://purl.org/dc/elements/1.1/');

        $get = fn($tag) => array_map('strval', $dc->xpath("dc:$tag") ?: []);

        return [
            'title' => $get('title'),
            'description' => $get('description'),
            'creator' => $get('creator'),
            'subject' => $get('subject'),
            'identifier' => $get('identifier'),
            'relation' => $get('relation'),
            'source' => $get('source'),
            'date' => $get('date'),
        ];
    }

    private function mapToSchema(array $dc): array
    {
        [$title_en, $title_th] = $this->splitLang($dc['title'] ?? []);
        [$abstract_en, $abstract_th] = $this->splitLang($dc['description'] ?? []);
        [$authors_en, $authors_th] = $this->splitAuthors($dc['creator'] ?? []);

        return [
            'article_id' => (string) Str::uuid(),
            'status' => "exclude",
            'sync_status' => 'syncing',

            'title_en' => $title_en,
            'title_th' => $title_th,

            'abstract_en' => $abstract_en,
            'abstract_th' => $abstract_th,

            'published_at' => $dc['date'][0] ?? null,

            'doi' => $this->extractDoi($dc['identifier'] ?? []),

            'keywords' => $dc['subject'] ?? null,

            'journal_en' => $this->parseSource($dc['source'] ?? [])['journal_en'],
            'journal_th' => $this->parseSource($dc['source'] ?? [])['journal_th'],

            'issue_en' => $this->parseSource($dc['source'] ?? [])['issue_en'],
            'issue_th' => $this->parseSource($dc['source'] ?? [])['issue_th'],

            'authors_en' => $authors_en,
            'authors_th' => $authors_th,

            'issn' => $this->parseSource($dc['source'] ?? [])['issn'],

            'article_url' => $this->extractArticleUrl($dc['identifier'] ?? []),
            'full_paper_url' => $this->extractFullPaperUrl($dc['relation'] ?? []),
        ];
    }

    private function splitLang(array $values): array
    {
        $th = [];
        $en = [];

        foreach ($values as $v) {
            if (!$v) continue;
            if ($this->isThai($v)) $th[] = trim($v);
            else $en[] = trim($v);
        }

        return [
            $en ? implode(' ', $en) : null,
            $th ? implode(' ', $th) : null,
        ];
    }

    private function splitAuthors(array $values): array
    {
        $en = [];
        $th = [];

        foreach ($values as $v) {
            if (!$v) continue;

            if ($this->isThai($v)) $th[] = trim($v);
            else $en[] = trim($v);
        }

        return [$en, $th];
    }

    private function isThai(string $text): bool
    {
        return preg_match('/[\x{0E00}-\x{0E7F}]/u', $text);
    }

    private function extractArticleUrl(array $ids): ?string
    {
        foreach ($ids as $v) {
            if (str_contains($v, '/article/view/')) return $v;
        }
        return null;
    }

    private function extractFullPaperUrl(array $rels): ?string
    {
        foreach ($rels as $v) {
            if (str_contains($v, '/article/view/')) {
                return str_replace('/view/', '/download/', $v);
            }
        }
        return null;
    }

    private function extractDoi(array $ids): ?string
    {
        foreach ($ids as $v) {
            if (preg_match('/^10\./', $v)) return $v;
        }
        return null;
    }

    private function parseSource(array $sources): array
    {
        $journal_en = $journal_th = $issue_en = $issue_th = $issn = null;

        foreach ($sources as $entry) {
            $entry = trim($entry);

            if (preg_match('/^\d{4}-\d{3}[\dX]$/', $entry)) {
                $issn = $entry;
                continue;
            }

            if (str_contains($entry, ';')) {
                [$j, $i] = array_pad(explode(';', $entry), 2, null);

                if ($this->isThai($entry)) {
                    $journal_th = trim($j);
                    $issue_th = trim($i);
                } else {
                    $journal_en = trim($j);
                    $issue_en = trim($i);
                }
            }
        }

        return compact('journal_en','journal_th','issue_en','issue_th','issn');
    }
}
