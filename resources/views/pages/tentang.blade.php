@extends('layouts.app')
@section('title', 'Tentang – Printify')
@section('content')
<section class="hero sm"><div class="wrap">
  <h2 class="t">Tentang Kami</h2><p class="sub" style="margin-bottom:0">Mengenal lebih dekat Printify.</p>
  <div class="about"><img src="{{ asset('img/tentang-1.jpg') }}" alt="Tempat percetakan">
  <div><h2>@include('partials.printer')Printify</h2><p>Printify adalah layanan print online yang membantu mahasiswa mencetak dokumen dengan lebih praktis. Mulai dari upload file, pengaturan spesifikasi, hingga pickup atau delivery dapat dilakukan dalam satu proses pemesanan.</p></div></div>
</div></section>
<div class="wrap" style="padding-top:36px"><div class="grid3">
@foreach([['c1','zap','Praktis','Pesan print tanpa harus antri'],['c2','shield','Transparan','Spesifikasi dan estimasi harga terlihat sebelum checkout'],['c3','truck','Fleksibel','Pilih pickup atau delivery sesuai kebutuhan.']] as $i => $c)
  <div class="card val {{ $c[0] }} rv" style="--d:{{ $i * .08 }}s">@include('partials.icon', ['n' => $c[1], 'w' => 2])<h3>{{ $c[2] }}</h3><p>{{ $c[3] }}</p></div>
@endforeach
</div>
<div class="fokus rv"><div>@include('partials.icon', ['n' => 'target'])<h3>Fokus Kami</h3><p>Membantu mahasiswa memenuhi kebutuhan cetak dokumen akademik dengan proses yang sederhana, cepat, dan mudah dipahami.</p></div><img src="{{ asset('img/tentang-2.jpg') }}" alt="Mesin cetak" loading="lazy"></div>
</div>
@endsection
