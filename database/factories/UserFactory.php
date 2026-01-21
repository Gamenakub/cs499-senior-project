<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween(
            '2025-01-01',
            '2025-12-31'
        );

        $lastLogin = fake()->dateTimeBetween(
            $createdAt,
            '2025-12-31'
        );

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),

            'email_verified_at' => fake()->boolean(80) ? $createdAt : null,

            'password' => static::$password ??= Hash::make('password'),

            'profile_path' => fake()->boolean(70)
                ? 'https://i.pravatar.cc/300?u=' . fake()->uuid()
                : null,

            'status' => fake()->randomElement(UserStatus::cases()),
            'role' => UserRole::USER,

            'remember_token' => Str::random(10),

            'created_at' => $createdAt,
            'last_login' => $lastLogin,
            'updated_at' => $lastLogin,
        ];
    }

    public function admin(): static
    {
        $createdAt = Carbon::create(2025, 12, 10, 9, 0, 0);
        $lastLogin = Carbon::create(2025, 12, 10, 12, 0, 0);

        return $this->state(fn () => [
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'role' => UserRole::ADMIN,
            'status' => UserStatus::ACTIVE,
            'email_verified_at' => $createdAt,
            'created_at' => $createdAt,
            'last_login' => $lastLogin,
            'updated_at' => $lastLogin,
        ]);
    }

    public function testUser(): static
    {
        $createdAt = Carbon::create(2025, 12, 15, 10, 0, 0);
        $lastLogin = Carbon::create(2025, 12, 15, 11, 0, 0);

        return $this->state(fn () => [
            'name' => 'Test User',
            'email' => 'user@test.com',
            'role' => UserRole::USER,
            'status' => UserStatus::ACTIVE,
            'email_verified_at' => $createdAt,
            'created_at' => $createdAt,
            'last_login' => $lastLogin,
            'updated_at' => $lastLogin,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn () => [
            'status' => UserStatus::ACTIVE,
        ]);
    }

    public function banned(): static
    {
        return $this->state(fn () => [
            'status' => UserStatus::BANNED,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => [
            'email_verified_at' => null,
        ]);
    }
}
