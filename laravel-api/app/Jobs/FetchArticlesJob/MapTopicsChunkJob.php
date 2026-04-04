<?php

namespace App\Jobs\FetchArticlesJob;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class MapTopicsChunkJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels, Batchable;

    public $timeout = 300;

    public function __construct(public array $articles) {}

    public function handle(): void
    {
        Http::timeout(300)->post(
            env('PYTHON_API_URL') . '/topics/analyze',
            [
                "articles" => $this->articles
            ]
        );
    }
}
