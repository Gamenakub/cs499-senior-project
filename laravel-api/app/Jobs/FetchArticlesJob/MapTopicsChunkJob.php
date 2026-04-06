<?php

namespace App\Jobs\FetchArticlesJob;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Throwable;

class MapTopicsChunkJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels, Batchable;

    public $timeout = 600;

    public function __construct(public array $articles) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $response = Http::timeout(580)->post(
            env('PYTHON_API_URL') . '/topics/analyze',
            [
                "articles" => $this->articles
            ]
        );

        if (!$response->successful()) {
            throw new \Exception('Analyze API failed');
        }
    }

    public function failed(Throwable $e)
    {
        $this->batch()?->cancel();
    }
}
