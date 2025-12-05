@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-4 mb-4">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted mb-2">Total Bookings</h6>
        <h2 style="color:var(--pink-500);">{{ $totalBookings }}</h2>
      </div>
    </div>
  </div>

  <div class="col-md-4 mb-4">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted mb-2">Completed</h6>
        <h2 style="color:#2dd4bf;">{{ $completedBookings }}</h2>
      </div>
    </div>
  </div>

  <div class="col-md-4 mb-4">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted mb-2">Total Revenue</h6>
        <h2 style="color:#10b981;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
      </div>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-body">
    <h5 class="mb-4">Recent Bookings</h5>
    <table class="table">
      <thead>
        <tr>
          <th>User</th>
          <th>Service</th>
          <th>Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentBookings as $b)
          <tr>
            <td>{{ $b->user->name }}</td>
            <td>{{ $b->service->name }}</td>
            <td>{{ $b->date }} {{ $b->time }}</td>
            <td><span class="badge bg-{{ $b->status=='pending' ? 'warning' : ($b->status=='confirmed' ? 'info' : ($b->status=='done' ? 'success' : 'danger')) }}">{{ $b->status }}</span></td>
            <td>
              <form action="{{ route('admin.bookings.changeStatus', $b->id) }}" method="POST" class="d-inline">
                @csrf
                <select name="status" class="form-select d-inline-block" style="width:auto" onchange="this.form.submit()">
                  <option value="pending" {{ $b->status=='pending'?'selected':'' }}>pending</option>
                  <option value="confirmed" {{ $b->status=='confirmed'?'selected':'' }}>confirmed</option>
                  <option value="done" {{ $b->status=='done'?'selected':'' }}>done</option>
                  <option value="rejected" {{ $b->status=='rejected'?'selected':'' }}>rejected</option>
                </select>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">No bookings yet</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
