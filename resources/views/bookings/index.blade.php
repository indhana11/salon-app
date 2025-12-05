@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3>Booking Saya</h3>
  <a href="{{ route('bookings.create') }}" class="btn btn-primary">Buat Booking</a>
</div>

<!-- Filter & Search -->
<div class="card mb-4">
  <div class="card-body">
    <form action="{{ route('bookings.index') }}" method="GET" class="row g-3">
      <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Cari layanan atau karyawan..." value="{{ $search ?? '' }}">
      </div>
      <div class="col-md-4">
        <select name="status" class="form-control">
          <option value="">-- Semua Status --</option>
          @foreach($statuses as $s)
            <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>
              {{ ucfirst($s) }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Cari</button>
      </div>
    </form>
  </div>
</div>

<table class="table table-hover">
  <thead class="table-light">
    <tr>
      <th>#</th>
      <th>Layanan</th>
      <th>Karyawan</th>
      <th>Tanggal</th>
      <th>Jam</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($bookings as $b)
      <tr>
        <td>{{ $b->id }}</td>
        <td>{{ $b->service->name }}</td>
        <td>{{ $b->employee->name ?? '-' }}</td>
        <td>{{ date('d M Y', strtotime($b->date)) }}</td>
        <td>{{ $b->time }}</td>
        <td>
          <span class="badge bg-{{ $b->status=='pending' ? 'warning' : ($b->status=='confirmed' ? 'info' : ($b->status=='done' ? 'success' : 'danger')) }}">
            {{ ucfirst($b->status) }}
          </span>
        </td>
        <td>
          <a href="{{ route('bookings.edit', $b->id) }}" class="btn btn-sm btn-secondary">Edit</a>
          <form action="{{ route('bookings.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel booking?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Cancel</button>
          </form>
          @if($b->status === 'done' && !$b->review)
            <a href="{{ route('reviews.create', $b) }}" class="btn btn-sm btn-warning">Review</a>
          @endif
          @if(!$b->transaction)
            <a href="{{ route('transaction.create', $b) }}" class="btn btn-sm btn-success">Bayar</a>
          @endif
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="7" class="text-center text-muted py-4">Tidak ada booking ditemukan</td>
      </tr>
    @endforelse
  </tbody>
</table>
@endsection
