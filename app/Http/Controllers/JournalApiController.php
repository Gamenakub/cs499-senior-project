<?php

namespace App\Http\Controllers;

use App\Models\JournalApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;

class JournalApiController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journalApis = JournalApi::query()->get();
        return view('journal-api.index', [
            'journalApis' => $journalApis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('journal-api.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $journalAPI = new JournalApi([
            'api_name' => $request->get('api_name'),
            'api_endpoint' => $request->get('api_endpoint'),
            'query_parameter' => $request->get('query_parameter'),
            'description' => $request->get('description')]);
        $journalAPI->save();
        return redirect()->route('journal-api.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JournalApi $journalApi)
    {
        return view('journal-api.form',['journalApi' => $journalApi]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JournalApi $journalApi)
    {
        $journalApi->api_name = $request->get('api_name');
        $journalApi->api_endpoint = $request->get('api_endpoint');
        $journalApi->query_parameter = $request->get('query_parameter');
        $journalApi->description = $request->get('description');

        $journalApi->save();

        return redirect()->route('journal-api.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JournalApi $journalApi)
    {
        $journalApi->delete();
        return redirect()->route('journal-api.index');
    }

    public function sync(JournalApi $journalApi)
    {
        $baseUrl = $journalApi->api_endpoint;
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
                return response()->json(['error' => 'Failed to fetch OAI records'], 500);
            }

            $xml = $this->cleanXml($response->body());

            $root = simplexml_load_string($xml, null, LIBXML_NOCDATA);
            if (! $root) {
                return response()->json(['error' => 'Invalid XML'], 500);
            }

            $namespaces = $root->getNamespaces(true);
            $oaiNs = $namespaces[''] ?? null;

            if (! $oaiNs) {
                return response()->json(['error' => 'OAI namespace missing'], 500);
            }

            $listRecords = $root->children($oaiNs)->ListRecords;

            if (! $listRecords) {
                break;
            }

            foreach ($listRecords->children($oaiNs)->record as $record) {

                $header = $record->children($oaiNs)->header;
                if ($header && (string)$header['status'] === 'deleted') {
                    continue;
                }

                $metadata = $record->children($oaiNs)->metadata;
                if (! $metadata) {
                    continue;
                }

                $dc = $metadata
                    ->children('http://www.openarchives.org/OAI/2.0/oai_dc/')
                    ->dc;

                if (! $dc) {
                    continue;
                }

                $records[] = $this->extractDcFields($dc);
            }

            $token = $listRecords->resumptionToken;
            $resumptionToken = $token && trim((string)$token) !== ''
                ? trim((string)$token)
                : null;

            usleep(7 * 1_000_000);

        } while ($resumptionToken);

        return response()->json([
            'count' => count($records),
            'records' => $records,
        ]);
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
