<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->is_admin) {
            // Admin dashboard with statistics
            $totalBookings = Booking::count();
            $completedBookings = Booking::where('status', 'done')->count();
            $totalRevenue = Transaction::sum('amount');
            $recentBookings = Booking::with(['user', 'service', 'employee'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('admin.dashboard', compact('totalBookings', 'completedBookings', 'totalRevenue', 'recentBookings'));
        } else {
            // Customer dashboard/profile
            $bookings = auth()->user()->bookings()->with(['service', 'employee'])->orderBy('date', 'desc')->get();
            $totalBookings = auth()->user()->bookings()->count();
            $completedBookings = auth()->user()->bookings()->where('status', 'done')->count();
            $totalSpent = Transaction::whereIn('booking_id', auth()->user()->bookings()->pluck('id'))->sum('amount');

            return view('profile.show', compact('bookings', 'totalBookings', 'completedBookings', 'totalSpent'));
        }
    }
}
