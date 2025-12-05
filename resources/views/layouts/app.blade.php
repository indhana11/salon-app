<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SalonApp</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Theme Pink Soft -->
  <style>
    :root{
      --pink-50: #fff0f6;
      --pink-100: #fde8f0;
      --pink-200: #fcd3e6;
      --pink-300: #f9b7d0;
      --pink-400: #f48fb1;
      --pink-500: #f06292;
      --pink-700: #d81b60;
      --bg: #fff;
      --muted: #6c6c6c;
    }

    body {
      padding-top: 76px;
      background: linear-gradient(180deg, var(--pink-50) 0%, var(--pink-100) 35%, #ffffff 60%);
      color: #222;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    .navbar {
      background: linear-gradient(90deg, var(--pink-300), var(--pink-500));
      box-shadow: 0 6px 18px rgba(208,27,96,0.08);
      border-bottom: 1px solid rgba(255,255,255,0.06);
    }

    .navbar .navbar-brand, .navbar .nav-link, .navbar .btn {
      color: #fff !important;
    }

    .card {
      border: none;
      border-radius: 14px;
      box-shadow: 0 10px 30px rgba(216,27,96,0.06);
      background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.90));
    }

    .btn-primary {
      background: var(--pink-400);
      border-color: var(--pink-400);
      color: #fff;
    }

    .btn-outline-primary {
      color: var(--pink-700);
      border-color: rgba(216,27,96,0.12);
    }

    .badge-pending { background:#ffe3b3; color:#6b4000; }
    .badge-confirmed { background:#d6f5ff; color:#0b5566; }
    .badge-done { background:#dff3e6; color:#0b4b1a; }
    .badge-rejected { background:#ffd6da; color:#5b0a0a; }

    .card-service { transition: transform .18s cubic-bezier(.2,.9,.3,1); }
    .card-service:hover { transform: translateY(-8px); }

    footer { margin-top:40px; padding:30px 0; color:var(--muted); text-align:center; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('services.index') }}">SalonApp</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('services.index') }}">Layanan</a></li>
        @auth
          <li class="nav-item"><a class="nav-link" href="{{ route('bookings.index') }}">Booking Saya</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
          @if(auth()->user()->is_admin)
            <li class="nav-item"><a class="nav-link" href="{{ route('employees.index') }}">Karyawan</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.bookings') }}">Semua Booking</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('services.index') }}">Manage Services</a></li>
          @endif
        @endauth
      </ul>

      <ul class="navbar-nav ms-auto">
        @guest
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
        @else
          <li class="nav-item"><span class="nav-link">Hi, {{ auth()->user()->username ?? auth()->user()->name }}</span></li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  @if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
  @endif

  @yield('content')
</div>

<footer>
  <div class="container">
    <small>© {{ date('Y') }} SalonApp • Built with Laravel</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
