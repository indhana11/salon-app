<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalonHours extends Model
{
    use HasFactory;

    protected $fillable = ['day_of_week', 'opening_time', 'closing_time', 'is_closed'];
    protected $table = 'salon_hours';

    public static function getAvailableHours($date)
    {
        $dayOfWeek = \Carbon\Carbon::parse($date)->format('l'); // e.g., "Monday"
        $salonHour = static::where('day_of_week', $dayOfWeek)->first();

        if (!$salonHour || $salonHour->is_closed) {
            return [];
        }

        $opening = \Carbon\Carbon::parse($salonHour->opening_time);
        $closing = \Carbon\Carbon::parse($salonHour->closing_time);
        $slots = [];

        while ($opening < $closing) {
            $slots[] = $opening->format('H:i');
            $opening->addMinutes(30);
        }

        return $slots;
    }
}
