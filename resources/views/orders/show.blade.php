@extends('layouts.app')
@section('title', 'Pesanan '.$order->order_no.' – Printify')
@section('content')
@php $L = ['Menunggu Pembayaran', 'Diproses', 'Siap Diambil', 'Selesai']; $st = $order->stage(); @endphp
<div class="wrap" id="ord" data-status="{{ route('orders.status', $order) }}" data-pay="{{ route('orders.pay', $order) }}" data-state="{{ $order->status }}">
<div class="sec"><h2 class="t">Status Pesanan</h2><p class="sub">Pantau proses cetak dokumen Anda.</p>
@if($order->status === 'cancelled')<div class="err">Pesanan dibatalkan atau pembayaran kedaluwarsa.</div>
@else<div class="steps" id="stp">@foreach($L as $i => $l)@if($i)<div class="ln"></div>@endif<div class="st {{ $i <= $st ? 'on' : '' }}"><i>{{ $i < $st ? '✓' : ($i === $st ? '●' : '') }}</i>{{ $l }}</div>@endforeach</div>@endif
<div class="dl rv"><h3>Detail Pesanan</h3>
  <div class="r"><span>No. Pesanan</span><b>#{{ $order->order_no }}</b></div>
  <div class="r"><span>Tanggal Pesanan</span><span>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</span></div>
  <div class="r"><span>Metode Pengambilan</span><span>{{ $order->method === 'delivery' ? 'Delivery' : 'Self Pick Up' }}</span></div>
  @if($order->address)<div class="r"><span>Alamat</span><span style="text-align:right">{{ $order->address }}</span></div>@endif
  @foreach($order->items as $i)<div class="r"><span>{{ $i->original_name }} <small>({{ $i->specText() }}, {{ $i->copies }}x)</small></span><span>Rp {{ number_format($i->price, 0, ',', '.') }}</span></div>@endforeach
  @if($order->delivery_fee)<div class="r"><span>Ongkos kirim</span><span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span></div>@endif
  <div class="r"><span>Total Pembayaran</span><b>Rp {{ number_format($order->total, 0, ',', '.') }}</b></div>
  <div class="r"><span>Status</span><span class="bdg {{ $order->isPaid() ? 'ok' : 'wt' }}" id="bdg">{{ $order->isPaid() ? 'Lunas' : ($order->status === 'cancelled' ? 'Dibatalkan' : 'Belum Lunas') }}</span></div>
</div>
<div class="row" style="justify-content:center">
  @if($order->status === 'pending')<button class="btn" id="pay">Bayar Sekarang</button>
    @if(app()->environment('local') && !config('midtrans.is_production'))<form method="POST" action="{{ route('orders.simulate', $order) }}">@csrf<button class="btn o">Simulasi Bayar (uji coba)</button></form>@endif
  @endif
  <a class="btn o" href="{{ route('orders.index') }}">Lihat Riwayat Pesanan</a>
</div></div></div>
@endsection
@push('scripts')<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>@endpush
