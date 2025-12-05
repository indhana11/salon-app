@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Karyawan</h3>
  <a href="{{ route('employees.create') }}" class="btn btn-primary">Tambah Karyawan</a>
</div>

<table class="table table-striped">
  <thead><tr><th>Nama</th><th>Keahlian</th><th>Telp</th><th>Aksi</th></tr></thead>
  <tbody>
    @foreach($employees as $emp)
      <tr>
        <td>{{ $emp->name }}</td>
        <td>{{ $emp->specialty }}</td>
        <td>{{ $emp->phone }}</td>
        <td>
          <a href="{{ route('employees.edit',$emp) }}" class="btn btn-sm btn-secondary">Edit</a>
          <form action="{{ route('employees.destroy',$emp) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
