@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Edit Layanan</h4>

    <form action="{{ route('services.update', $service) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
      </div>

      <div class="mb-3">
        <label>Kategori</label>
        <select name="category" class="form-control" required>
          <option value="Hair" {{ $service->category === 'Hair' ? 'selected' : '' }}>Hair</option>
          <option value="Face" {{ $service->category === 'Face' ? 'selected' : '' }}>Face</option>
          <option value="Nails" {{ $service->category === 'Nails' ? 'selected' : '' }}>Nails</option>
          <option value="Eyebrow/Lashes" {{ $service->category === 'Eyebrow/Lashes' ? 'selected' : '' }}>Eyebrow/Lashes</option>
          <option value="Massage/Spa" {{ $service->category === 'Massage/Spa' ? 'selected' : '' }}>Massage/Spa</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="price" class="form-control" value="{{ $service->price }}" required>
      </div>

      <div class="mb-3">
        <label>Durasi (menit)</label>
        <input type="number" name="duration_minutes" class="form-control" value="{{ $service->duration_minutes }}">
      </div>

      <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control">{{ $service->description }}</textarea>
      </div>

      <button class="btn btn-primary">Update</button>
    </form>
  </div>
</div>
@endsection
