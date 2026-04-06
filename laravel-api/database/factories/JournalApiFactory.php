<?php

namespace Database\Factories;

use App\Enums\JournalApi\JournalApiStatus;
use App\Enums\JournalApi\JournalApiSyncStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JournalApi>
 */
class JournalApiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(5),
            'endpoint' => $this->faker->url(),
            'query_parameter' => $this->faker->word(),
            'description' => $this->faker->paragraph(),
            'status' => JournalApiStatus::ACTIVE,
            'sync_status' => JournalApiSyncStatus::IDLE,
        ];
    }
}
