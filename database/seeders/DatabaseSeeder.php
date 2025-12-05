<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat 1 user default (opsional, boleh kamu hapus kalau tidak perlu)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Memanggil seeder lain
        $this->call([
            ServiceSeeder::class,
            EmployeeSeeder::class,
            AdminUserSeeder::class,
            SalonHoursSeeder::class,
        ]);
    }
}
