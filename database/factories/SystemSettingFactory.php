<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\SystemSetting; // <-- HANYA INI YANG DIGUNAKAN, PASTIKAN 'S' BESAR
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SystemSetting>
 */
class SystemSettingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SystemSetting::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'setting_key' => fake()->unique()->slug(3, false, 'setting_'),
            'setting_value' => fake()->word(),
            'description' => fake()->sentence(),
            'setting_group' => fake()->randomElement(['general', 'appearance', 'email', 'integration']),
        ];
    }

    /**
     * State for application name setting.
     */
    public function appName(string $name = 'My WMS App'): static
    {
        return $this->state(fn (array $attributes) => [
            'setting_key' => 'app_name',
            'setting_value' => $name,
            'description' => 'The name of the application displayed throughout the system.',
            'setting_group' => 'general',
        ]);
    }

    /**
     * State for contact email setting.
     */
    public function contactEmail(string $email = 'support@example.com'): static
    {
        return $this->state(fn (array $attributes) => [
            'setting_key' => 'contact_email',
            'setting_value' => $email,
            'description' => 'Email address for customer support contact.',
            'setting_group' => 'email',
        ]);
    }

    /**
     * State for company address setting.
     */
    public function companyAddress(string $address = 'Jl. Raya No. 123, Kota ABC'): static
    {
        return $this->state(fn (array $attributes) => [
            'setting_key' => 'company_address',
            'setting_value' => $address,
            'description' => 'The physical address of the company.',
            'setting_group' => 'general',
        ]);
    }
 
    /**
     * State for integer or other numeric settings.
     * Ensure the numeric value is stored as a string.
     */
    public function numeric(string $key, int|float $value, ?string $description = null, string $group = 'general'): static
    {
        return $this->state(fn (array $attributes) => [
            'setting_key' => $key,
            'setting_value' => (string) $value, // Cast to string for storage
            'description' => $description,
            'setting_group' => $group,
        ]);
    }
}
