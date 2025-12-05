@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Berikan Review</h4>
    <p class="text-muted">Layanan: <strong>{{ $booking->service->name }}</strong> • Tanggal: <strong>{{ date('d M Y', strtotime($booking->date)) }}</strong></p>

    <form action="{{ route('reviews.store', $booking) }}" method="POST">
      @csrf

      <div class="mb-3">
        <label class="form-label">Rating</label>
        <div class="d-flex gap-2" id="star-rating">
          @for($i = 1; $i <= 5; $i++)
            <input type="radio" name="rating" value="{{ $i }}" id="star-{{ $i }}" class="star-radio" style="display: none;" required>
            <label for="star-{{ $i }}" class="star-label" data-value="{{ $i }}" style="font-size: 2.5rem; cursor: pointer; color: #ddd; transition: color 0.2s;">
              ⭐
            </label>
          @endfor
        </div>
        @error('rating')<span class="text-danger small d-block mt-2">{{ $message }}</span>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Komentar (opsional)</label>
        <textarea name="comment" class="form-control" rows="4" placeholder="Bagikan pengalaman Anda..."></textarea>
        @error('comment')<span class="text-danger small">{{ $message }}</span>@enderror
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">Kirim Review</button>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

<style>
  .star-label {
    transition: color 0.2s ease;
  }

  .star-label:hover,
  .star-label:hover ~ .star-label {
    color: #ffc107 !important;
  }

  .star-radio:checked + .star-label,
  .star-radio:checked ~ .star-label {
    color: #ffc107 !important;
  }
</style>

<script>
  const starLabels = document.querySelectorAll('.star-label');
  const starRadios = document.querySelectorAll('.star-radio');

  starLabels.forEach((label, index) => {
    // On click
    label.addEventListener('click', function() {
      starRadios[index].checked = true;
      updateStars(index);
    });

    // On hover
    label.addEventListener('mouseenter', function() {
      starLabels.forEach((l, i) => {
        if (i <= index) {
          l.style.color = '#ffc107';
        } else {
          l.style.color = '#ddd';
        }
      });
    });
  });

  // Reset on mouse leave
  document.getElementById('star-rating').addEventListener('mouseleave', function() {
    updateStars(-1);
  });

  function updateStars(checkedIndex) {
    starLabels.forEach((label, i) => {
      if (starRadios[i].checked) {
        label.style.color = '#ffc107';
      } else if (i <= checkedIndex) {
        label.style.color = '#ffc107';
      } else {
        label.style.color = '#ddd';
      }
    });
  }

  // Initialize
  starRadios.forEach((radio, index) => {
    if (radio.checked) {
      updateStars(index);
    }
  });
</script>
@endsection
