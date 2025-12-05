@extends('layouts.app')

@section('content')
<h3>All Bookings (Admin)</h3>

<table class="table">
  <thead><tr><th>ID</th><th>User</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
    @foreach($bookings as $b)
      <tr>
        <td>{{ $b->id }}</td>
        <td>{{ $b->user->name }}</td>
        <td>{{ $b->service->name }}</td>
        <td>{{ $b->date }}</td>
        <td>{{ $b->time }}</td>
        <td>{{ $b->status }}</td>
        <td>
          <form action="{{ route('bookings.changeStatus',$b) }}" method="POST" class="d-inline">
            @csrf
            <select name="status" class="form-select d-inline-block" style="width:auto">
              <option value="pending" {{ $b->status=='pending'?'selected':'' }}>pending</option>
              <option value="confirmed" {{ $b->status=='confirmed'?'selected':'' }}>confirmed</option>
              <option value="done" {{ $b->status=='done'?'selected':'' }}>done</option>
              <option value="rejected" {{ $b->status=='rejected'?'selected':'' }}>rejected</option>
            </select>
            <button class="btn btn-sm btn-primary">Update</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
