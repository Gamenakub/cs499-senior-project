<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'status' => 'active',
        ]);

        User::factory()
            ->count(20)
            ->active()
            ->create();

        User::factory()
            ->count(5)
            ->banned()
            ->create();
    }
}
