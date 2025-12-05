@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Review</h4>
    <p class="text-muted">
      Layanan: <strong>{{ $review->booking->service->name }}</strong> 
      • Oleh: <strong>{{ $review->user->name }}</strong>
    </p>

    <div class="mb-3">
      <div style="font-size: 1.5rem; color: #ffc107;">
        @for($i = 0; $i < $review->rating; $i++)
          ⭐
        @endfor
      </div>
      <p class="mt-2"><strong>Rating: {{ $review->rating }}/5</strong></p>
    </div>

    <div class="mb-3">
      <p>{{ $review->comment ?? 'Tidak ada komentar' }}</p>
    </div>

    <p class="text-muted small">Dibuat: {{ $review->created_at->format('d M Y H:i') }}</p>

    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>
@endsection
