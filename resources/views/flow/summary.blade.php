@extends('layouts.app')
@section('title', 'Ringkasan Pesanan – Printify')
@section('content')
<div class="wrap">
@include('partials.steps', ['n' => 3])
<h2 class="t">Ringkasan Pesanan</h2><p class="sub">Periksa kembali detail pesanan Anda.</p>
<form method="POST" action="{{ route('flow.checkout') }}" id="sum" data-sub="{{ $items->sum('price') }}" data-fee="{{ $fee }}">@csrf
<div class="tw"><table><tr><th>File</th><th>Spesifikasi</th><th>Jumlah</th><th>Harga</th><th></th></tr>
@foreach($items as $i)
<tr><td><b>{{ $i->original_name }}</b><small>{{ $i->pages }} Halaman</small></td><td><b>{{ $i->specText() }}</b><small>{{ $i->finText() }}</small></td><td>{{ $i->copies }}x</td><td><b>Rp {{ number_format($i->price, 0, ',', '.') }}</b></td>
<td><a href="{{ route('flow.spec', $i) }}" style="color:var(--pri2);font-weight:600">Ubah</a></td></tr>
@endforeach
</table></div>
<a class="link" href="{{ route('flow.upload') }}" style="display:inline-block">+ Tambah File Lain</a>
<h3 class="l" style="margin-top:26px;font-size:17px">Metode Pengambilan</h3>
<div class="chips" style="margin-top:8px">
  <label class="chip"><input type="radio" name="method" value="pickup" hidden checked>Self Pick Up</label>
  <label class="chip"><input type="radio" name="method" value="delivery" hidden>Delivery (+Rp {{ number_format($fee, 0, ',', '.') }})</label>
</div>
<div class="addr" id="addr"><div><textarea name="address" rows="3" placeholder="Alamat lengkap pengiriman">{{ old('address') }}</textarea></div></div>
<div class="tot"><span>Estimasi Total</span><span id="total">Rp {{ number_format($items->sum('price'), 0, ',', '.') }}</span></div>
<div class="row"><a class="btn o" href="{{ route('flow.upload') }}">Kembali</a><button class="btn">Checkout</button></div>
</form></div>
@endsection
