<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@salon.test'],
            [
                'name' => 'Admin Salon',
                'password' => Hash::make('password123'), // ganti password jika perlu
                'is_admin' => true,
            ]
        );
    }
}

