<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\Service;

class BookingController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tampilkan semua booking
    public function index()
    {
        $query = Booking::with(['service', 'employee', 'user'])
            ->where('user_id', auth()->id());

        // Filter by status
        $status = request('status');
        if ($status && in_array($status, ['pending', 'confirmed', 'done', 'rejected'])) {
            $query->where('status', $status);
        }

        // Search by service name atau employee name
        $search = request('search');
        if ($search) {
            $query->whereHas('service', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy('date', 'desc')->get();
        $statuses = ['pending', 'confirmed', 'done', 'rejected'];

        return view('bookings.index', compact('bookings', 'statuses', 'status', 'search'));
    }

    // Form tambah booking
    public function create()
    {
        // PERBAIKAN: Menggunakan $services dan $employees agar cocok dengan bookings/create.blade.php
        $services = Service::all();
        $employees = Employee::all();

        return view('bookings.create', compact('services', 'employees')); // Mengganti 'layanans' dan 'karyawans'
    }

    // Simpan booking
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id', 
            'employee_id' => 'nullable|exists:employees,id',
            'date' => 'required|date',
            'time' => 'required'
        ]);

        Booking::create([
            'user_id' => auth()->id(),
            'service_id' => $request->service_id,
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'time' => $request->time,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil ditambahkan!');
    }

    // Edit booking
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        // PERBAIKAN: Menggunakan $services dan $employees agar cocok dengan bookings/edit.blade.php
        $services =Service::all();
        $employees =Employee::all();

        return view('bookings.edit', compact('booking', 'services', 'employees')); // Mengganti 'layanans' dan 'karyawans'
    }

    // Update booking
    public function update(Request $request, $id)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'employee_id' => 'nullable|exists:employees,id',
            'date' => 'required|date',
            'time' => 'required',
            'status' => 'required|in:pending,confirmed,done,rejected'
        ]);

        $booking = Booking::findOrFail($id);

        $booking->update([
            'service_id' => $request->service_id,
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'time' => $request->time,
            'notes' => $request->notes,
            'status' => $request->status
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil diupdate!');
    }

    // Hapus booking
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return back()->with('success', 'Booking berhasil dihapus!');
    }

    // Admin view all bookings
    public function adminIndex()
    {
        $this->authorize('isAdmin');

        $bookings = Booking::with(['service', 'employee', 'user'])
            ->orderBy('date', 'desc')
            ->get();

        return view('bookings.admin_index', compact('bookings'));
    }

    // Admin change status booking
    public function changeStatus(Request $request, $id)
    {
        $this->authorize('isAdmin');
        
        $request->validate([
            'status' => 'required|in:pending,confirmed,done,rejected'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Status booking berhasil diubah!');
    }
}