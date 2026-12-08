@extends('layouts.app')
@section('title', 'Admin – Printify')
@section('content')
<div class="wrap"><div class="sec"><h2 class="t">Admin – Pesanan Masuk</h2><p class="sub">Unduh berkas, cetak, lalu ubah status pesanan.</p>
<div class="tw"><table><tr><th>Pesanan</th><th>Pelanggan</th><th>Berkas</th><th>Total</th><th>Status</th></tr>
@foreach($orders as $o)
<tr><td><b>#{{ $o->order_no }}</b><small>{{ $o->created_at->translatedFormat('d M, H:i') }}</small><small>{{ $o->method === 'delivery' ? 'Delivery: '.$o->address : 'Self Pick Up' }}</small></td>
<td>{{ $o->user->name }}<small>{{ $o->user->email }}</small></td>
<td>@foreach($o->items as $i)<div><a style="color:var(--pri2);font-weight:600" href="{{ route('file.download', $i) }}">{{ $i->original_name }}</a><small>{{ $i->pages }} hlm • {{ $i->specText() }} • {{ $i->finText() }} • {{ $i->copies }}x</small></div>@endforeach</td>
<td>Rp {{ number_format($o->total, 0, ',', '.') }}<small><span class="bdg {{ $o->isPaid() ? 'ok' : 'wt' }}">{{ $o->isPaid() ? 'Lunas' : 'Belum bayar' }}</span></small></td>
<td>@if($o->isPaid())<form method="POST" action="{{ route('admin.update', $o) }}" class="pm">@csrf<select name="status">@foreach(['processing' => 'Diproses', 'ready' => 'Siap Diambil', 'done' => 'Selesai'] as $k => $l)<option value="{{ $k }}" @selected($o->status === $k)>{{ $l }}</option>@endforeach</select><button class="btn s">Simpan</button></form>@else<small>{{ $o->status === 'cancelled' ? 'Dibatalkan' : 'Menunggu pembayaran' }}</small>@endif</td></tr>
@endforeach
</table></div>
<div class="row">@if($orders->previousPageUrl())<a class="btn o s" href="{{ $orders->previousPageUrl() }}">← Sebelumnya</a>@else<span></span>@endif @if($orders->nextPageUrl())<a class="btn o s" href="{{ $orders->nextPageUrl() }}">Berikutnya →</a>@endif</div>
</div></div>
@endsection
