<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LlmApi;
use App\Enums\LlmApiStatus;

class LlmApiSeeder extends Seeder
{
    public function run(): void
    {
        LlmApi::factory()->count(5)->create();
    }
}
