@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5 class="mb-3">Profile</h5>
        <div class="mb-3">
          <label class="text-muted">Name</label>
          <p class="font-weight-bold">{{ auth()->user()->name }}</p>
        </div>
        <div class="mb-3">
          <label class="text-muted">Username</label>
          <p class="font-weight-bold">{{ auth()->user()->username }}</p>
        </div>
        <div class="mb-3">
          <label class="text-muted">Email</label>
          <p class="font-weight-bold">{{ auth()->user()->email }}</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-pink">Edit Profile</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5 class="mb-3">Booking Stats</h5>
        <div class="mb-3">
          <label class="text-muted">Total Bookings</label>
          <h3 style="color:var(--pink-500);">{{ $totalBookings }}</h3>
        </div>
        <div class="mb-3">
          <label class="text-muted">Completed</label>
          <h3 style="color:#10b981;">{{ $completedBookings }}</h3>
        </div>
        <div>
          <label class="text-muted">Total Spent</label>
          <h3 style="color:#f59e0b;">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h3>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-body">
    <h5 class="mb-4">My Booking History</h5>
    <table class="table">
      <thead>
        <tr>
          <th>Service</th>
          <th>Date</th>
          <th>Employee</th>
          <th>Status</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        @forelse($bookings as $b)
          <tr>
            <td>{{ $b->service->name }}</td>
            <td>{{ $b->date }} {{ $b->time }}</td>
            <td>{{ $b->employee->name ?? '-' }}</td>
            <td><span class="badge bg-{{ $b->status=='pending' ? 'warning' : ($b->status=='confirmed' ? 'info' : ($b->status=='done' ? 'success' : 'danger')) }}">{{ $b->status }}</span></td>
            <td>{{ Str::limit($b->notes, 50) }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">No bookings yet</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
