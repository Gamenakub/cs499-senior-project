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
        $journals = [
            [
                'name' => 'ECTI Transaction on Application Research and Development',
                'endpoint' => 'https://ph02.tci-thaijo.org/index.php/index/oai',
                'query_parameter' => 'ectiard',
                'description' => 'วารสารด้านงานวิจัยและพัฒนาทางด้านแอปพลิเคชันและเทคโนโลยีสารสนเทศ',
            ],
            [
                'name' => 'Journal of Academic Information and Technology',
                'endpoint' => 'https://so09.tci-thaijo.org/index.php/index/oai',
                'query_parameter' => 'jait_ssru',
                'description' => 'วารสารทางวิชาการด้านสารสนเทศและเทคโนโลยี',
            ],
            [
                'name' => 'International Journal of Applied Computer Technology and Information Systems',
                'endpoint' => 'https://ph01.tci-thaijo.org/index.php/index/oai',
                'query_parameter' => 'IJACTIS',
                'description' => 'วารสารนานาชาติด้านเทคโนโลยีคอมพิวเตอร์ประยุกต์และระบบสารสนเทศ',
            ],
            [
                'name' => 'Journal of the Thai Medical Informatics Association',
                'endpoint' => 'https://he03.tci-thaijo.org/index.php/index/oai',
                'query_parameter' => 'jtmi',
                'description' => 'วารสารด้านสารสนเทศทางการแพทย์ของประเทศไทย',
            ],
            [
                'name' => 'Journal of Computer and Creative Technology',
                'endpoint' => 'https://so13.tci-thaijo.org/index.php/index/oai',
                'query_parameter' => 'jcct',
                'description' => 'วารสารด้านคอมพิวเตอร์และเทคโนโลยีเชิงสร้างสรรค์',
            ],
        ];

        foreach ($journals as $journal) {
            JournalApi::factory()->create($journal);
        }

        JournalApi::factory()->count(5)->create();
    }
}
