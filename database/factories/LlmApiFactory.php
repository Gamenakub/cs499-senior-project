<?php

namespace Database\Factories;

use App\Models\LlmApi;
use App\Enums\LlmApiStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class LlmApiFactory extends Factory
{
    protected $model = LlmApi::class;

    public function definition(): array
    {
        $versions = [
            'gemini-1.5-flash' => 'Google Gemini 1.5 Flash',
            'gemini-1.5-pro'   => 'Google Gemini 1.5 Pro',
            'gemini-2.0-flash' => 'Google Gemini 2.0 Flash',
            'gemini-2.0-pro'   => 'Google Gemini 2.0 Pro',
            'gemini-2.5-flash' => 'Google Gemini 2.5 Flash',
            'gemini-2.5-pro'   => 'Google Gemini 2.5 Pro',
        ];

        $version = $this->faker->randomElement(array_keys($versions));

        return [
            'name' => $versions[$version],
            'model' => 'gemini',
            'version' => $version,
            'api_key' => $this->faker->uuid(),
            'description' => $this->faker->sentence(),
            'prompt' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement([
                LlmApiStatus::ACTIVE,
                LlmApiStatus::INACTIVE,
            ]),
        ];
    }
}
