@extends('layouts.app')
@section('title', 'Pesanan Saya – Printify')
@section('content')
@php $lbl = ['pending' => 'Menunggu Pembayaran', 'processing' => 'Diproses', 'ready' => 'Siap Diambil', 'done' => 'Selesai', 'cancelled' => 'Dibatalkan']; @endphp
<div class="wrap"><div class="sec"><h2 class="t">Riwayat Pesanan</h2><p class="sub">Semua pesanan cetak Anda.</p>
@forelse($orders as $i => $o)
  <a href="{{ route('orders.show', $o) }}" class="card sv rv" style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px;--d:{{ min($i, 6) * .05 }}s"><span><b>#{{ $o->order_no }}</b> <small style="color:var(--mut)">{{ $o->created_at->translatedFormat('d M Y, H:i') }}</small></span><span><span class="bdg {{ $o->isPaid() ? 'ok' : 'wt' }}">{{ $lbl[$o->status] }}</span> &nbsp;<b>Rp {{ number_format($o->total, 0, ',', '.') }}</b></span></a>
@empty
  <p class="sub">Belum ada pesanan.</p><a class="btn" href="{{ route('flow.upload') }}">Cetak Sekarang →</a>
@endforelse
</div></div>
@endsection
