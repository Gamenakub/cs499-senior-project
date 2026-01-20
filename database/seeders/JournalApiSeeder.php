<?php

namespace Database\Seeders;

use App\Models\JournalApi;
use Illuminate\Database\Seeder;

class JournalApiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        JournalApi::factory()->ectiard()->create();
        JournalApi::factory()->jait()->create();
        JournalApi::factory()->ijactis()->create();
        JournalApi::factory()->jtmi()->create();
        JournalApi::factory()->jcct()->create();
    }
}
