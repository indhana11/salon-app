<?php

namespace Database\Seeders;

use App\Models\SalonHours;
use Illuminate\Database\Seeder;

class SalonHoursSeeder extends Seeder
{
    public function run(): void
    {
        $hours = [
            ['day_of_week' => 'Monday', 'opening_time' => '09:00', 'closing_time' => '18:00', 'is_closed' => false],
            ['day_of_week' => 'Tuesday', 'opening_time' => '09:00', 'closing_time' => '18:00', 'is_closed' => false],
            ['day_of_week' => 'Wednesday', 'opening_time' => '09:00', 'closing_time' => '18:00', 'is_closed' => false],
            ['day_of_week' => 'Thursday', 'opening_time' => '09:00', 'closing_time' => '18:00', 'is_closed' => false],
            ['day_of_week' => 'Friday', 'opening_time' => '09:00', 'closing_time' => '20:00', 'is_closed' => false],
            ['day_of_week' => 'Saturday', 'opening_time' => '10:00', 'closing_time' => '21:00', 'is_closed' => false],
            ['day_of_week' => 'Sunday', 'opening_time' => '00:00', 'closing_time' => '00:00', 'is_closed' => true],
        ];

        foreach ($hours as $hour) {
            SalonHours::updateOrCreate(
                ['day_of_week' => $hour['day_of_week']],
                $hour
            );
        }
    }
}
