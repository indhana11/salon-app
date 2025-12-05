<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Booking $booking)
    {
        // Check apakah user adalah pemilik booking
        if ($booking->user_id !== auth()->id()) {
            return redirect()->route('bookings.index')->with('error', 'Anda tidak dapat membuat review untuk booking ini');
        }

        // Check apakah booking sudah selesai
        if ($booking->status !== 'done') {
            return redirect()->route('bookings.index')->with('error', 'Review hanya bisa dibuat setelah booking selesai');
        }

        // Check apakah review sudah ada
        if ($booking->review) {
            return redirect()->route('bookings.index')->with('error', 'Review sudah ada untuk booking ini');
        }

        return view('reviews.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        // Check apakah user adalah pemilik booking
        if ($booking->user_id !== auth()->id()) {
            return redirect()->route('bookings.index')->with('error', 'Anda tidak dapat membuat review untuk booking ini');
        }

        // Check apakah booking sudah selesai
        if ($booking->status !== 'done') {
            return redirect()->route('bookings.index')->with('error', 'Review hanya bisa dibuat setelah booking selesai');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'user_id' => auth()->id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Terima kasih untuk review Anda!');
    }

    public function show(Review $review)
    {
        return view('reviews.show', compact('review'));
    }
}
