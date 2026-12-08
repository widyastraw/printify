@extends('layouts.app')
@section('title', 'Layanan – Printify')
@section('content')
<div class="wrap"><div class="sec">
  <h2 class="t">Layanan Kami</h2><p class="sub" style="max-width:760px">Berbagai layanan print untuk mendukung kebutuhan dokumen mahasiswa dengan hasil berkualitas dan proses yang praktis.</p>
  <div class="grid3">
  @foreach([['c4','Print Hitam Putih','Cetak tugas, makalah, laporan, dan dokumen kuliah dengan hasil jelas dan rapi.',1],['c1','Print Warna','Cetak dokumen berwarna dengan hasil yang tajam dan berkualitas.',1],['c7','Jilid','Pilihan jilid dan cover untuk laporan, makalah, atau tugas akhir.',1],['c5','Laminating','Melindungi dokumen agar lebih rapi, tahan lama, dan tidak mudah rusak.',1],['c2','Scan Dokumen','Mengubah dokumen fisik menjadi file digital dengan hasil yang jelas.',0],['c6','Fotokopi','Penggandaan dokumen sesuai dengan jumlah yang diinginkan.',0]] as $i => $c)
    @php $img = asset('img/layanan-'.($i + 1).'.jpg'); @endphp
    @if($c[3])
    <a href="{{ route('flow.upload') }}" class="card sv {{ $c[0] }} rv" style="--d:{{ ($i % 3) * .07 }}s"><img class="photo" src="{{ $img }}" alt="{{ $c[1] }}" loading="lazy"><h3>{{ $c[1] }}</h3><p>{{ $c[2] }}</p></a>
    @else
    <div class="card {{ $c[0] }} rv" style="--d:{{ ($i % 3) * .07 }}s"><img class="photo" src="{{ $img }}" alt="{{ $c[1] }}" loading="lazy"><h3>{{ $c[1] }}</h3><p>{{ $c[2] }}</p><p style="margin-top:8px;font-size:14px">Tersedia langsung di kantor kami.</p></div>
    @endif
  @endforeach
  </div>
</div></div>
@endsection
