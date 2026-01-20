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

    public function ectiard()
    {
        return $this->state(fn () => [
            'name' => 'ECTI Transaction on Application Research and Development',
            'endpoint' => 'https://ph02.tci-thaijo.org/index.php/index/oai',
            'query_parameter' => 'ectiard',
            'description' => 'วารสารด้านงานวิจัยและพัฒนาทางด้านแอปพลิเคชันและเทคโนโลยีสารสนเทศ',
        ]);
    }

    public function jait()
    {
        return $this->state(fn () => [
            'name' => 'Journal of Academic Information and Technology',
            'endpoint' => 'https://so09.tci-thaijo.org/index.php/index/oai',
            'query_parameter' => 'jait_ssru',
            'description' => 'วารสารทางวิชาการด้านสารสนเทศและเทคโนโลยี',
        ]);
    }

    public function ijactis()
    {
        return $this->state(fn () => [
            'name' => 'International Journal of Applied Computer Technology and Information Systems',
            'endpoint' => 'https://ph01.tci-thaijo.org/index.php/index/oai',
            'query_parameter' => 'IJACTIS',
            'description' => 'วารสารนานาชาติด้านเทคโนโลยีคอมพิวเตอร์ประยุกต์และระบบสารสนเทศ',
        ]);
    }

    public function jtmi()
    {
        return $this->state(fn () => [
            'name' => 'Journal of the Thai Medical Informatics Association',
            'endpoint' => 'https://he03.tci-thaijo.org/index.php/index/oai',
            'query_parameter' => 'jtmi',
            'description' => 'วารสารด้านสารสนเทศทางการแพทย์ของประเทศไทย',
        ]);
    }

    public function jcct()
    {
        return $this->state(fn () => [
            'name' => 'Journal of Computer and Creative Technology',
            'endpoint' => 'https://so13.tci-thaijo.org/index.php/index/oai',
            'query_parameter' => 'jcct',
            'description' => 'วารสารด้านคอมพิวเตอร์และเทคโนโลยีเชิงสร้างสรรค์',
        ]);
    }
}
