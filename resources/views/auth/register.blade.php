@extends('layouts.app')
@section('title', 'Daftar – Printify')
@section('content')
<div class="wrap"><form class="fm card" method="POST" action="{{ route('register') }}">@csrf
  <h2 class="t">Daftar</h2><p class="sub" style="margin-bottom:0">Buat akun Printify gratis.</p>
  <label>Nama</label><input name="name" value="{{ old('name') }}" required autofocus>
  <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
  <label>Password (min. 8 karakter)</label><input type="password" name="password" required>
  <label>Ulangi Password</label><input type="password" name="password_confirmation" required>
  <button class="btn" style="width:100%;margin-top:18px">Daftar</button>
  <p class="sub" style="font-size:15px;margin:16px 0 0">Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--pri2);font-weight:700">Masuk</a></p>
</form></div>
@endsection
