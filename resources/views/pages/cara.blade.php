@extends('layouts.app')
@section('title', 'Cara Kerja – Printify')
@section('content')
<div class="wrap"><div class="sec">
  <h2 class="t">Cara Kerja</h2><p class="sub">Pesan print jadi lebih mudah dengan beberapa langkah sederhana.</p>
  <div class="how">
  @foreach([['cloud','Upload Dokumen','Unggah file yang ingin dicetak (PDF, DOC, DOCX) dengan ukuran maksimal 50 MB.'],['sliders','Atur Spesifikasi','Pilih ukuran kertas, jenis cetak (hitam putih/warna), jumlah rangkap, dan finishing (jilid/laminating, dll).'],['card','Checkout & Bayar','Cek ringkasan pesanan, pilih metode pengambilan (pickup/delivery), lalu lakukan pembayaran.'],['box','Terima Pesanan','Pantau status pesanan di lokasi atau tunggu pesanan dikirim.']] as $i => $h)
    @if($i)<span class="hl"></span>@endif
    <div class="hw rv" style="--d:{{ $i * .08 }}s"><div class="ci">@include('partials.icon', ['n' => $h[0], 'w' => 1.7])<em>{{ $i + 1 }}</em></div><h3>{{ $h[1] }}</h3><p>{{ $h[2] }}</p></div>
  @endforeach
  </div>
  <div class="band rv"><img src="{{ asset('img/cara-kerja.jpg') }}" alt="Mesin fotokopi" loading="lazy"><div><h3>Print Tanpa Harus Antre</h3><p>Pesan kebutuhan print secara online, atur spesifikasi sesuai kebutuhan, lalu pilih pickup atau delivery.</p></div></div>
</div></div>
@endsection
