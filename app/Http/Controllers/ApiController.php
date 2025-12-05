<?php

namespace App\Http\Controllers;

use App\Models\SalonHours;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function getAvailableTimes(Request $request)
    {
        $date = $request->query('date');

        if (!$date) {
            return response()->json(['error' => 'Date required'], 400);
        }

        $availableTimes = SalonHours::getAvailableHours($date);
        $dayOfWeek = Carbon::parse($date)->format('l');
        $salonHour = SalonHours::where('day_of_week', $dayOfWeek)->first();

        return response()->json([
            'times' => $availableTimes,
            'opening_time' => $salonHour ? $salonHour->opening_time : null,
            'closing_time' => $salonHour ? $salonHour->closing_time : null,
        ]);
    }
}
