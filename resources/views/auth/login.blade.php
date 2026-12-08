@extends('layouts.app')
@section('title', 'Masuk – Printify')
@section('content')
<div class="wrap"><form class="fm card" method="POST" action="{{ route('login') }}">@csrf
  <h2 class="t">Masuk</h2><p class="sub" style="margin-bottom:0">Masuk untuk mulai mencetak.</p>
  <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
  <label>Password</label><input type="password" name="password" required>
  <label class="ck"><input type="checkbox" name="remember"> Ingat saya</label>
  <button class="btn" style="width:100%;margin-top:18px">Masuk</button>
  <p class="sub" style="font-size:15px;margin:16px 0 0">Belum punya akun? <a href="{{ route('register') }}" style="color:var(--pri2);font-weight:700">Daftar</a></p>
</form></div>
@endsection
