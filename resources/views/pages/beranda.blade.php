@extends('layouts.app')
@section('content')
<section class="hero"><div class="wrap">
  <div class="txt"><h1>Cetak Lebih Mudah untuk Mahasiswa</h1>
  <p>Layanan print online cepat, murah, dan berkualitas khusus untuk kebutuhan tugas, makalah, skripsi, dan dokumen kuliah Anda.</p>
  <div class="btns"><a class="btn" href="{{ route('flow.upload') }}">Cetak Sekarang →</a><a class="btn o" href="{{ route('cara') }}">Lihat Cara Kerja</a></div></div>
  <img src="{{ asset('img/hero.png') }}" alt="Mahasiswi membawa dokumen untuk dicetak">
</div></section>
<div class="wrap"><div class="sec">
  <h2 class="t">Layanan Kami</h2><p class="sub">Pilih jenis layanan cetak yang Anda butuhkan</p>
  <div class="grid4">
  @foreach([['c1','file','Print Hitam Putih','Mulai Rp '.config('printify.price.bw').'/lembar'],['c2','palette','Print Warna','Mulai Rp '.config('printify.price.color').'/lembar'],['c3','book','Jilid Dokumen','Jilid lem dan spiral'],['c4','shield','Laminating','Proteksi dokumen aman']] as $i => $c)
    <a href="{{ route('flow.upload') }}" class="card sv {{ $c[0] }} rv" style="--d:{{ $i * .07 }}s"><div class="it-ic">@include('partials.icon', ['n' => $c[1]])</div><h3>{{ $c[2] }}</h3><p>{{ $c[3] }}</p></a>
  @endforeach
  </div>
  <div class="proc rv"><h2>Proses Mudah Hasil Maksimal</h2><div class="grid3">
  @foreach([['clock','Tanpa Antre','Upload online, ambil setelah selesai.'],['zap','Proses Cepat','Dikerjakan dengan mesin berkecepatan tinggi.'],['truck','Aman & Delivery','Opsi kirim ke tempat anda langsung.']] as $x)
    <div class="it">@include('partials.icon', ['n' => $x[0]])<div><b>{{ $x[1] }}</b><span class="d">{{ $x[2] }}</span></div></div>
  @endforeach
  </div></div>
</div></div>
@endsection
