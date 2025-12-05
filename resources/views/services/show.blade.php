@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>{{ $service->name }}</h4>
    <p class="text-muted">{{ $service->duration_minutes }} menit • Rp {{ number_format($service->price,0,',','.') }}</p>
    <p>{{ $service->description }}</p>

    @auth
      <a href="{{ route('bookings.create') }}?service_id={{ $service->id }}" class="btn btn-success">Book Sekarang</a>
    @else
      <a href="{{ route('login') }}" class="btn btn-primary">Login untuk booking</a>
    @endauth
  </div>
</div>
@endsection
