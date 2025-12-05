@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Bayar Booking #{{ $booking->id }}</h4>
    <p>Layanan: {{ $booking->service->name }} — Rp {{ number_format($booking->service->price,0,',','.') }}</p>

    <form action="{{ route('transaction.store', $booking) }}" method="POST">
      @csrf
      <div class="mb-3">
        <label>Jumlah (Rp)</label>
        <input type="number" name="amount" class="form-control" value="{{ $booking->service->price }}" required>
      </div>
      <div class="mb-3">
        <label>Metode</label>
        <select name="method" class="form-control">
          <option value="cash">Cash</option>
          <option value="transfer">Transfer</option>
        </select>
      </div>
      <button class="btn btn-success">Simpan Pembayaran</button>
    </form>
  </div>
</div>
@endsection
