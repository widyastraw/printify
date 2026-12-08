@extends('layouts.app')
@section('title', 'Spesifikasi – Printify')
@section('content')
@php
  $chip = fn($name, $val, $label, $on) => '<label class="chip"><input type="radio" name="'.$name.'" value="'.$val.'" hidden '.($on ? 'checked' : '').'>'.$label.'</label>';
@endphp
<div class="wrap">
@include('partials.steps', ['n' => 2])
<form method="POST" action="{{ route('flow.saveSpec', $item) }}" id="spec" data-cfg="{{ json_encode(config('printify')) }}">@csrf
<div class="spec"><div>
  <h2 class="t">Atur Spesifikasi Print</h2><p class="sub" style="margin-bottom:0">Pilih spesifikasi cetak sesuai kebutuhan Anda.</p>
  <h3 class="l">Ukuran Kertas</h3><div class="chips">@foreach(['A4','F4','A3'] as $s){!! $chip('size', $s, $s, $item->size === $s) !!}@endforeach</div>
  <h3 class="l">Jenis Cetak</h3><div class="chips">{!! $chip('color', 0, 'Hitam Putih', !$item->color) !!}{!! $chip('color', 1, 'Warna', $item->color) !!}</div>
  <h3 class="l">Cetak Sisi</h3><div class="chips">{!! $chip('sides', 1, '1 Sisi', $item->sides == 1) !!}{!! $chip('sides', 2, '2 Sisi', $item->sides == 2) !!}</div>
  <h3 class="l">Jumlah Halaman</h3><input class="num" type="number" name="pages" min="1" max="5000" value="{{ $item->pages }}"><small style="color:var(--mut)">Terdeteksi otomatis, koreksi jika kurang tepat.</small>
  <h3 class="l">Jumlah Rangkap</h3><div class="qty"><button type="button" data-q="-1">-</button><input name="copies" type="number" min="1" max="500" value="{{ $item->copies }}"><button type="button" data-q="1">+</button></div>
  <h3 class="l">Finishing (Opsional)</h3>
  <div class="chips">@foreach(config('printify.bind_label') as $k => $l){!! $chip('bind', $k, $l, $item->bind === $k) !!}@endforeach
    <input type="hidden" name="lam" value="0"><label class="chip"><input type="checkbox" name="lam" value="1" hidden {{ $item->lam ? 'checked' : '' }}>Laminating</label></div>
</div>
<div class="pv"><h3>Preview Dokumen</h3>
  <div class="box"><div><span class="pdf">{{ strtoupper(pathinfo($item->original_name, PATHINFO_EXTENSION)) }}</span><div>{{ $item->original_name }}</div></div></div>
  <b style="font-size:19px">{{ $item->original_name }}</b>
  <div style="color:var(--mut)"><span id="pp">{{ $item->pages }}</span> halaman • Ukuran <span id="ps">{{ $item->size }}</span></div>
  <div class="price" id="price">Estimasi: Rp 0</div>
</div></div>
<div class="row"><a class="btn o" href="{{ route('flow.upload') }}">Kembali</a><button class="btn">Selanjutnya</button></div>
</form></div>
@endsection
