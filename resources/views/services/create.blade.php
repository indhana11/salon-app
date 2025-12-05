@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Tambah Layanan</h4>

    <form action="{{ route('services.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Kategori</label>
        <select name="category" class="form-control" required>
          <option value="">-- Pilih Kategori --</option>
          <option value="Hair">Hair</option>
          <option value="Face">Face</option>
          <option value="Nails">Nails</option>
          <option value="Eyebrow/Lashes">Eyebrow/Lashes</option>
          <option value="Massage/Spa">Massage/Spa</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="price" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Durasi (menit)</label>
        <input type="number" name="duration_minutes" class="form-control">
      </div>

      <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"></textarea>
      </div>

      <button class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>
@endsection
