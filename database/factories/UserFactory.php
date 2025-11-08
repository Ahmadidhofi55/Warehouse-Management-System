<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User; // Penting: Pastikan model User di-import

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'), // Default password 'password'
            'remember_token' => Str::random(10),
            'role' => 'staff', // Default role jika tidak ada state yang dipanggil
        ];
    }

    /**
     * State untuk membuat user Administrator.
     */
    public function administrator(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'administrator',
            ];
        });
    }

    /**
     * State untuk membuat user Manager.
     */
    public function manager(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'manager',
            ];
        });
    }

    /**
     * State untuk membuat user Staff.
     */
    public function staff(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'staff',
            ];
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
