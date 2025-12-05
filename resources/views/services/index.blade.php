@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3>Daftar Layanan</h3>
  @if(auth()->check() && auth()->user()->is_admin)
    <a href="{{ route('services.create') }}" class="btn btn-primary">Tambah Layanan</a>
  @endif
</div>

<!-- Category Filter -->
<div class="mb-4 pb-3 border-bottom">
  <p class="small text-muted mb-2">Filter Kategori:</p>
  <div class="btn-group flex-wrap" role="group">
    <a href="{{ route('services.index') }}" class="btn btn-sm {{ !$selected_category ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
    @foreach($categories as $cat)
      <a href="{{ route('services.index', ['category' => $cat]) }}" class="btn btn-sm {{ $selected_category === $cat ? 'btn-primary' : 'btn-outline-primary' }}">{{ $cat }}</a>
    @endforeach
  </div>
</div>

<div class="row">
  @forelse($services as $s)
    <div class="col-md-4 mb-3">
      <div class="card card-service">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <h5 class="card-title mb-0">{{ $s->name }}</h5>
              <span class="badge bg-light text-dark small">{{ $s->category }}</span>
            </div>
          </div>
          <p class="small text-muted">{{ $s->duration_minutes }} menit • Rp {{ number_format($s->price,0,',','.') }}</p>
          <p class="card-text">{{ Str::limit($s->description, 120) }}</p>
          <a href="{{ route('services.show',$s) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
          @if(auth()->check() && auth()->user()->is_admin)
            <a href="{{ route('services.edit',$s) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('services.destroy',$s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
          @endif
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <p class="text-center text-muted">Tidak ada layanan untuk kategori ini.</p>
    </div>
  @endforelse
</div>
@endsection
