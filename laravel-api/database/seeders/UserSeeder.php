<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@test.com',
                'role' => UserRole::ADMIN,
                'status' => UserStatus::ACTIVE,
                'password' => Hash::make('password'),
                'created_at' => Carbon::create(2025, 12, 10, 9, 0, 0),
                'last_login' => Carbon::create(2025, 12, 10, 12, 0, 0),
            ],
            [
                'name' => 'Admin',
                'email' => 'admin2@test.com',
                'role' => UserRole::ADMIN,
                'status' => UserStatus::ACTIVE,
                'password' => Hash::make('password'),
                'created_at' => Carbon::create(2025, 12, 10, 9, 0, 0),
                'last_login' => Carbon::create(2025, 12, 10, 12, 0, 0),
            ],
            [
                'name' => 'Test User',
                'email' => 'user@test.com',
                'role' => UserRole::USER,
                'status' => UserStatus::ACTIVE,
                'password' => Hash::make('password'),
                'created_at' => Carbon::create(2025, 12, 15, 10, 0, 0),
                'last_login' => Carbon::create(2025, 12, 15, 11, 0, 0),
            ],
        ];

        foreach ($users as $user) {
            User::factory()->create([
                ...$user,
                'email_verified_at' => $user['created_at'],
                'updated_at' => $user['last_login'],
            ]);
        }

        User::factory()->count(10)->create();
    }
}
