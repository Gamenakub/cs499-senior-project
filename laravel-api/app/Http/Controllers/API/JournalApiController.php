<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\JournalApiRequest;
use App\Http\Resources\JournalApiResource;
use App\Models\JournalApi;
use App\Models\Article;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class JournalApiController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', JournalApi::class);
        return JournalApiResource::collection(JournalApi::all());
    }

    public function store(JournalApiRequest $request)
    {
        Gate::authorize('create', JournalApi::class);
        $journalApi = JournalApi::create($request->validated());
        return (new JournalApiResource($journalApi))->response()->setStatusCode(201);
    }

    public function show(JournalApi $journalApi)
    {
        Gate::authorize('view', JournalApi::class);
        return new JournalApiResource($journalApi);
    }

    public function update(JournalApiRequest $request, JournalApi $journalApi)
    {
        $journalApi->update($request->validated());
        return new JournalApiResource($journalApi);
    }

    public function destroy(JournalApi $journalApi)
    {
        Gate::authorize('delete', JournalApi::class);
        $journalApi->delete();
        return response()->json(['message' => 'deleted']);
    }

    public function sync(JournalApi $journalApi, \App\Services\ArticleService $service)
    {
        Gate::authorize('sync', JournalApi::class);

        $records = [];
        $articleIds = [];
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

            if (!$response->successful()) {
                continue;
            }

            $xmlString = $this->cleanXml($response->body());

            libxml_use_internal_errors(true);
            $root = simplexml_load_string($xmlString, null, LIBXML_NOCDATA);

            if (!$root) {
                libxml_clear_errors();
                continue;
            }

            $namespaces = $root->getNamespaces(true);
            $oai = $namespaces[''] ?? null;

            if (!$oai) continue;

            $listRecords = $root->children($oai)->ListRecords;
            if (!$listRecords) break;

            foreach ($listRecords->children($oai)->record as $record) {

                $dc = $record->children($oai)->metadata
                    ?->children('http://www.openarchives.org/OAI/2.0/oai_dc/')
                    ->dc ?? null;

                if (!$dc) continue;

                $dcFields = $this->extractDcFields($dc);
                $mapped = $this->mapToSchema($dcFields);

                $mapped['article_url'] =
                    $mapped['article_url']
                    ?? ($dcFields['identifier'][0] ?? null)
                    ?? (string) \Illuminate\Support\Str::uuid();

                $records[] = $mapped;
            }

            $token = $listRecords->resumptionToken ?? null;
            $resumptionToken = $token && trim((string)$token) !== ''
                ? trim((string)$token)
                : null;

        } while ($resumptionToken);

        $thaiMap = $this->fetchThaiAuthorMap(
            str_replace('index/oai', $journalApi->query_parameter . '/oai', $journalApi->endpoint),
            $journalApi->query_parameter
        );

        $records = $this->enrichThaiAuthors($records, $thaiMap);
        $records = $service->filterDuplicateWithNeo4j($records);

        if (empty($records)) {
            return response()->json([
                'message' => 'no new data'
            ]);
        }

        $articleIds = [];

        foreach ($records as $mapped) {

            $articleId = $service->create($mapped);

            $articleIds[] = $articleId;
        }
        if (empty($records)) {
            return response()->json([
                'message' => 'no data after filtering',
                'hint' => 'check article_url extraction or duplicates'
            ]);
        }

        $response = Http::timeout(0)
            ->post(env('PYTHON_API_URL') . '/analyze', $records);

        $data = $response->json();
        foreach ($data as $item) {

            $id = $item['article_id'] ?? null;
            $relevant = $item['relevant'] ?? false;

            if (!$id) continue;

            \App\Models\ArticleClassification::updateOrCreate(
                ['article_id' => $id],
                [
                    'journal_id' => $journalApi->id,
                    'status' => $relevant ? 'include' : 'exclude'
                ]
            );
        }

        foreach ($articleIds as $id) {
            $service->updateSyncStatus($id, 'done');
        }

        $journalApi->update([
            'sync_status' => 'done'
        ]);

        return response()->json([
            'message' => 'sync completed',
            'created' => count($records),
            'classified' => count($data)
        ]);
    }
    private function cleanXml(string $xml): string
    {
        $xml = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $xml);
        $xml = preg_replace('/&(?!amp;|lt;|gt;|quot;|apos;)/', '&amp;', $xml);
        return $xml;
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

    private function splitAuthors(array $values): array
    {
        $en = [];
        $th = [];

        foreach ($values as $v) {
            if (!$v) continue;

            if ($this->isThai($v)) {
                $th[] = trim($v);
            } else {
                $en[] = trim($v);
            }
        }

        return [$en, $th];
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

    private function fetchThaiAuthorMap(string $endpoint, string $set): array
    {
        $map = [];
        $resumptionToken = null;

        do {
            $params = $resumptionToken
                ? ['verb' => 'ListRecords', 'resumptionToken' => $resumptionToken]
                : [
                    'verb' => 'ListRecords',
                    'metadataPrefix' => 'oai_dc',
                    'set' => $set,
                ];

            $res = Http::timeout(120)->get($endpoint, $params);

            if (!$res->successful()) break;

            $xml = simplexml_load_string($this->cleanXml($res->body()), null, LIBXML_NOCDATA);
            if (!$xml) break;

            $ns = $xml->getNamespaces(true);
            $oai = $ns[''] ?? null;

            $records = $xml->children($oai)->ListRecords ?? null;
            if (!$records) break;

            foreach ($records->children($oai)->record as $record) {

                $dc = $record->children($oai)->metadata
                    ?->children('http://www.openarchives.org/OAI/2.0/oai_dc/')
                    ->dc ?? null;

                if (!$dc) continue;

                $ids = array_map('strval', $dc->xpath("dc:identifier") ?: []);

                $articleUrl = null;
                foreach ($ids as $v) {
                    if (str_contains($v, '/article/view/')) {
                        $articleUrl = $v;
                        break;
                    }
                }

                if (!$articleUrl) continue;

                $creators = array_map('strval', $dc->xpath("dc:creator") ?: []);

                $thai = array_filter($creators, fn($c) => $this->isThai($c));

                if (!empty($thai)) {
                    $map[$articleUrl] = array_values($thai);
                }
            }

            $token = $records->resumptionToken ?? null;
            $resumptionToken = $token ? trim((string)$token) : null;

        } while ($resumptionToken);

        return $map;
    }

    public function enrichThaiAuthors(array $articles, array $map): array
    {
        foreach ($articles as &$a) {

            if (empty($a['authors_th']) && isset($map[$a['article_url']])) {
                $a['authors_th'] = $map[$a['article_url']];
            }
        }

        return $articles;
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
