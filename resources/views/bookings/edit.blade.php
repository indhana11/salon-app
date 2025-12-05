@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Edit Booking</h4>

    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label>Layanan</label>
        <select name="service_id" class="form-control" required>
          <option value="">-- Pilih layanan --</option>
          @foreach($services as $s)
            <option value="{{ $s->id }}" {{ $booking->service_id == $s->id ? 'selected':'' }}>{{ $s->name }} ({{ $s->duration_minutes }}m) - Rp {{ number_format($s->price,0,',','.') }}</option>
          @endforeach
        </select>
        @error('service_id')
          <span class="text-danger">{{ $message }}</span>
        @enderror
      </div>

      <div class="mb-3">
        <label>Karyawan (opsional)</label>
        <select name="employee_id" class="form-control">
          <option value="">- Random -</option>
          @foreach($employees as $e)
            <option value="{{ $e->id }}" {{ $booking->employee_id == $e->id ? 'selected':'' }}>{{ $e->name }} ({{ $e->specialty }})</option>
          @endforeach
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Tanggal</label>
          <input type="date" name="date" class="form-control" value="{{ $booking->date }}" required>
          @error('date')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>
        <div class="col-md-6 mb-3">
          <label>Jam</label>
          <input type="time" name="time" class="form-control" value="{{ $booking->time }}" required>
          @error('time')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>
      </div>

      <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
          <option value="pending" {{ $booking->status == 'pending' ? 'selected':'' }}>Pending</option>
          <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected':'' }}>Confirmed</option>
          <option value="done" {{ $booking->status == 'done' ? 'selected':'' }}>Done</option>
          <option value="rejected" {{ $booking->status == 'rejected' ? 'selected':'' }}>Rejected</option>
        </select>
        @error('status')
          <span class="text-danger">{{ $message }}</span>
        @enderror
      </div>

      <div class="mb-3">
        <label>Catatan</label>
        <textarea name="notes" class="form-control">{{ $booking->notes }}</textarea>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">Update Booking</button>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
