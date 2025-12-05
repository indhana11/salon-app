<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController; // FIX Laravel 12

class TransactionController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Booking $booking)
    {
        // simple create payment form
        return view('transactions.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'method' => 'required'
        ]);

        Transaction::create([
            'booking_id' => $booking->id,
            'amount'     => $request->amount,
            'method'     => $request->method
        ]);

        // Update status booking menjadi selesai
        $booking->update(['status' => 'done']);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Transaction recorded & booking done.');
    }
}