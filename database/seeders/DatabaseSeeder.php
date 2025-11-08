<?php

namespace Database\Seeders;

use App\Models\system_setting;
use App\Models\User;
use Database\Factories\SystemSettingFactory;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

         // Administrator
        User::factory()->administrator()->create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        // Manager
        User::factory()->manager()->create([
            'name' => 'Manager Gudang',
            'email' => 'manager@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        // Staff
        User::factory()->staff()->create([
            'name' => 'Staff Operasional',
            'email' => 'staff@gmail.com',
            'password' => Hash::make('12345678'),
        ]);
        User::factory()->staff()->count(5)->create();
        User::factory()->manager()->count(2)->create();

          $this->call([
            SystemSettingSeeder::class,
        ]);
    }
}
