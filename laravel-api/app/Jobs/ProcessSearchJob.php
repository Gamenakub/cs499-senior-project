<?php

namespace App\Jobs;

use App\Events\SearchProgressUpdated;
use App\Models\SearchResult;
use App\Models\SearchSession;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class ProcessSearchJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public $timeout = 600;

    public function __construct(
        public int $sessionId,
        public array $payload,
        public bool $isAdvanced
    ) {}

    public function handle()
    {
        SearchSession::where('id', $this->sessionId)
            ->update(['status' => 'processing']);

        $endpoint = $this->isAdvanced ? '/search-advance' : '/search';

        $response = Http::timeout(580)->post(
            env('PYTHON_API_URL') . $endpoint,
            $this->payload
        );

        if (!$response->successful()) {

            SearchSession::where('id', $this->sessionId)
                ->update(['status' => 'done']);

            broadcast(new SearchProgressUpdated(
                $this->sessionId,
                'done',
                100,
                'error'
            ));
        }

        $data = $response->json();

        $results = $data['results'] ?? [];

        SearchSession::where('id', $this->sessionId)->update([
            'narrower_topics' => $data['narrower_topics'] ?? [],
            'broader_topics' => $data['broader_topics'] ?? [],
        ]);

        $done = 0;

        foreach (array_chunk($results, 10) as $chunk) {

            $rows = [];

            foreach ($chunk as $i => $r) {
                $rows[] = [
                    'search_session_id' => $this->sessionId,
                    'article_id' => $r['id'],
                    'score' => $r['score'],
                    'rank' => $done + $i + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            SearchResult::insert($rows);

            $done += count($chunk);

            usleep(100000);
        }

        SearchSession::where('id', $this->sessionId)
            ->update(['status' => 'done']);

        broadcast(new SearchProgressUpdated(
            $this->sessionId,
            'done',
            100,
            'done'
        ));
    }
}
