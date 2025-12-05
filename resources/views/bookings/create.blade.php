@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Buat Booking</h4>

    <form action="{{ route('bookings.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label>Layanan</label>
        <select name="service_id" class="form-control" required>
          <option value="">-- Pilih layanan --</option>
          @foreach($services as $s)
            <option value="{{ $s->id }}" {{ request('service_id')== $s->id ? 'selected':'' }}>{{ $s->name }} ({{ $s->duration_minutes }}m) - Rp {{ number_format($s->price,0,',','.') }}</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Karyawan (opsional)</label>
        <select name="employee_id" class="form-control">
          <option value="">- Random -</option>
          @foreach($employees as $e)
            <option value="{{ $e->id }}">{{ $e->name }} ({{ $e->specialty }})</option>
          @endforeach
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Tanggal</label>
          <input type="date" name="date" id="booking-date" class="form-control" required min="{{ date('Y-m-d') }}">
          <small class="text-muted" id="salon-hours"></small>
        </div>
        <div class="col-md-6 mb-3">
          <label>Jam</label>
          <select name="time" id="booking-time" class="form-control" required>
            <option value="">-- Pilih jam terlebih dahulu --</option>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label>Catatan</label>
        <textarea name="notes" class="form-control"></textarea>
      </div>

      <button class="btn btn-success">Buat Booking</button>
    </form>
  </div>
</div>

<script>
document.getElementById('booking-date').addEventListener('change', async function() {
    const date = this.value;
    if (!date) return;

    try {
        const response = await fetch(`/api/available-times?date=${date}`);
        const data = await response.json();
        
        const timeSelect = document.getElementById('booking-time');
        timeSelect.innerHTML = '<option value="">-- Pilih jam --</option>';
        
        if (data.times.length === 0) {
            timeSelect.innerHTML = '<option value="">Salon tutup pada hari ini</option>';
            document.getElementById('salon-hours').textContent = 'Salon tutup';
        } else {
            data.times.forEach(time => {
                const option = document.createElement('option');
                option.value = time;
                option.textContent = time;
                timeSelect.appendChild(option);
            });
            document.getElementById('salon-hours').textContent = `Jam operasional: ${data.opening_time} - ${data.closing_time}`;
        }
    } catch (error) {
        console.error('Error:', error);
    }
});
</script>
@endsection
