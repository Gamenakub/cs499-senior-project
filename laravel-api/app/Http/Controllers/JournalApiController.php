<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Enums\JournalApi\JournalApiStatus;
use App\Http\Requests\JournalApiRequest;
use App\Models\Article;
use App\Models\Journal;
use App\Models\JournalApi;
use App\Models\Volume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;

class JournalApiController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', JournalApi::class);
        $journalApis = JournalApi::query()->get();
        return view('journal-apis.index', [
            'apis' => $journalApis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', JournalApi::class);
        return view('journal-apis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JournalApiRequest $request)
    {
        Gate::authorize('create', JournalApi::class);
        $journalApi = new JournalApi();
        $data = $request->validated();
        $journalApi->fill($data)->save();

        return redirect()
            ->route('journal-apis.index')
            ->with('success', 'Journal API created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(JournalApi $journalApi)
    {
        Gate::authorize('view', JournalApi::class);
        return view('journal-apis.show', ['journalApi' => $journalApi]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JournalApi $journalApi)
    {
        Gate::authorize('update', JournalApi::class);
        return view('journal-apis.edit',['journalApi' => $journalApi]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JournalApiRequest $request, JournalApi $journalApi)
    {
        Gate::authorize('update', JournalApi::class);
        $data = $request->validated();
        $journalApi->fill($data)->save();

        return redirect()
            ->route('journal-apis.show', $journalApi)
            ->with('success', 'Journal API updated successfully.');
    }

    public function updateStatus(Request $request, JournalApi $journalApi)
    {
        Gate::authorize('update', JournalApi::class);
        $journalApi->update([
            'status' => $request->boolean('status')
                ? JournalApiStatus::ACTIVE
                : JournalApiStatus::INACTIVE,
        ]);

        return back();
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JournalApi $journalApi)
    {
        Gate::authorize('delete', JournalApi::class);
        $journalApi->delete();
        return redirect()
            ->route('journal-apis.index')
            ->with('success', 'Journal API deleted successfully.');
    }

    public function sync(JournalApi $journalApi)
    {
        Gate::authorize('sync', JournalApi::class);
        $baseUrl = $journalApi->endpoint;
        $setName = $journalApi->query_parameter;

        $records = [];
        $resumptionToken = null;
        $existingIdentifiers = Article::pluck('article_url')
            ->filter()
            ->flip();

        $headers = [
            'User-Agent' => 'Academic-RAG-Bot/1.0 (research use)',
        ];

        try {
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

                if (!$response->successful()) {
                    return response()->json(['error' => 'Failed to fetch OAI records'], 500);
                }

                $xml = $this->cleanXml($response->body());

                $root = simplexml_load_string($xml, null, LIBXML_NOCDATA);
                if (!$root) {
                    return response()->json(['error' => 'Invalid XML'], 500);
                }

                $namespaces = $root->getNamespaces(true);
                $oaiNs = $namespaces[''] ?? null;

                if (!$oaiNs) {
                    return response()->json(['error' => 'OAI namespace missing'], 500);
                }

                $listRecords = $root->children($oaiNs)->ListRecords;

                if (!$listRecords) {
                    break;
                }

                foreach ($listRecords->children($oaiNs)->record as $record) {

                    $header = $record->children($oaiNs)->header;
                    if ($header && (string)$header['status'] === 'deleted') {
                        continue;
                    }

                    $metadata = $record->children($oaiNs)->metadata;
                    if (!$metadata) {
                        continue;
                    }

                    $dc = $metadata
                        ->children('http://www.openarchives.org/OAI/2.0/oai_dc/')
                        ->dc;

                    if (!$dc) {
                        continue;
                    }

                    $dcFields = $this->extractDcFields($dc);

                    $identifier = $dcFields['identifier'][0] ?? null;

                    if (! $identifier) {
                        continue;
                    }

                    if (isset($existingIdentifiers[$identifier])) {
                        continue;
                    }

                    $records[] = $dcFields;
                }

                $token = $listRecords->resumptionToken;
                $resumptionToken = $token && trim((string)$token) !== ''
                    ? trim((string)$token)
                    : null;

                usleep(7 * 1_000_000);

            } while ($resumptionToken);

            if (empty($records)) {
                return back()->with('success', 'No new articles to sync.');
            }

            $response = Http::timeout(0)->post(
                config('services.ai.url') . '/analyze',
                $records
            );

            $data = $response->json();

            foreach ($data as $record) {
                $externalId = $record['identifier'][0] ?? null;

                if (!$externalId) {
                    continue;
                }

                if (Article::where('article_url', $externalId)->exists()) {
                    continue;
                }


                $issn = $this->extractIssn($record['source'] ?? []);

                $source = $record['source'][0] ?? null;

                $journalName = $this->extractJournalName($source);

                $journal = Journal::firstOrCreate(
                    ['issn' => $issn],
                    [
                        'name' => $journalName,
                    ]
                );

                $volumeInfo = $this->extractVolumeFromSource($source);

                $volumeNumber = $volumeInfo['volume'];
                $issueNumber = $volumeInfo['issue'];
                $year = $volumeInfo['year'];

                $volume = null;

                if ($volumeNumber) {
                    $volume = Volume::firstOrCreate(
                        [
                            'journal_id' => $journal->id,
                            'volume' => $volumeNumber,
                            'issue' => $issueNumber,
                        ],
                        [
                            'year' => $year,
                        ]
                    );
                }

                Article::create([
                    'journal_api_id' => $journalApi->id,
                    'journal_id' => $journal->id,
                    'volume_id' => $volume?->id,

                    'title' => $record['title'][0] ?? null,
                    'abstract' => $record['description'][0] ?? null,

                    'authors' => $record['creator'] ?? [],
                    'keywords' => $record['subject'] ?? [],

                    'language' => $record['language'][0] ?? null,
                    'article_url' => $record['identifier'][0] ?? null,
                    'full_paper_url' => $record['relation'][0] ?? null,

                    'sync_status' => 'pending',
                    'status' => ($record['relevant'] ?? true)
                        ? ArticleStatus::INCLUDE->value
                        : ArticleStatus::EXCLUDE->value,
                ]);

            }
            $journalApi->update([
                'sync_status' => 'done',
            ]);
            return back()->with('success', 'Articles sync successfully.');
        } catch (\Throwable $e) {
            $journalApi->update(['sync_status' => 'idle']);
            throw $e;
        }
    }

    private function extractJournalName(?string $source): ?string
    {
        if (! $source) {
            return null;
        }

        $name = trim(explode(';', $source, 2)[0]);

        return $name !== '' ? $name : null;
    }


    private function extractIssn(array $sources): ?string
    {
        foreach ($sources as $source) {
            if (preg_match('/\b\d{4}-\d{3}[0-9X]\b/', $source, $m)) {
                return $m[0];
            }
        }
        return null;
    }

    private function extractVolumeFromSource(?string $source): array
    {
        if (! $source) {
            return ['volume' => null, 'issue' => null, 'year' => null];
        }

        if (preg_match(
            '/Vol\.?\s*(\d+)\s*No\.?\s*(\d+)\s*\((\d{4})\)/i',
            $source,
            $m
        )) {
            return [
                'volume' => (int) $m[1],
                'issue'  => (int) $m[2],
                'year'   => (int) $m[3],
            ];
        }

        return ['volume' => null, 'issue' => null, 'year' => null];
    }

    private function cleanXml(string $xml): string
    {
        return preg_replace(
            '/[\x00-\x08\x0B\x0C\x0E-\x1F]/',
            '',
            $xml
        );
    }

    private function extractDcFields(\SimpleXMLElement $dc): array
    {
        $dc->registerXPathNamespace('dc', 'http://purl.org/dc/elements/1.1/');

        $get = fn ($tag) => array_map(
            'strval',
            $dc->xpath("dc:$tag") ?: []
        );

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
