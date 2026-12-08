<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Printify – Cetak Lebih Mudah untuk Mahasiswa')</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header><div class="wrap nav">
  <a class="logo" href="{{ route('home') }}">@include('partials.printer')Printify</a>
  <nav>
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home','flow.*','orders.*') ? 'on' : '' }}">Beranda</a>
    <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'on' : '' }}">Layanan</a>
    <a href="{{ route('cara') }}" class="{{ request()->routeIs('cara') ? 'on' : '' }}">Cara Kerja</a>
    <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'on' : '' }}">Tentang</a>
    @auth
    <div class="um">
      <button class="av" type="button" aria-label="Menu akun">@include('partials.icon', ['n' => 'user'])</button>
      <div class="dd"><b>{{ auth()->user()->name }}</b>
        <a href="{{ route('orders.index') }}">Pesanan Saya</a>
        @if(auth()->user()->is_admin)<a href="{{ route('admin.index') }}">Admin</a>@endif
        <form method="POST" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
      </div>
    </div>
    @else
    <a class="btn s" href="{{ route('login') }}" style="margin-left:6px">Masuk</a>
    @endauth
  </nav>
</div></header>
@if(session('ok'))<div class="wrap"><div class="flash">{{ session('ok') }}</div></div>@endif
@if($errors->any())<div class="wrap"><div class="err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif
<main class="page">@yield('content')</main>
<footer class="fo"><div class="wrap">
  <div><a class="logo" href="{{ route('home') }}">@include('partials.printer')Printify</a><b>Kontak</b><div>support@@printify.co.id</div><div>+62 812-3456-7890</div></div>
  <div><b>Kantor</b><div>Jl. Kampus Raya No. 12, Medan</div><div>Senin–Sabtu, 08:00–18:00</div></div>
</div></footer>
<div class="wrap cp">© {{ date('Y') }} Printify. Layanan print online cepat, murah, dan berkualitas untuk kebutuhan dokumen kuliah.</div>
@stack('scripts')
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
