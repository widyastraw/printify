@extends('layouts.app')
@section('title', 'Upload Dokumen – Printify')
@section('content')
<div class="wrap">
  @include('partials.steps', ['n' => 1])
  <h2 class="t">Upload Dokumen</h2>
  <p class="sub" style="margin-bottom:20px">Pilih file yang ingin dicetak. Format file: PDF, DOC, DOCX (Maks. {{ config('printify.max_mb') }} MB)</p>
  <div class="drop" id="dz" data-url="{{ route('flow.store') }}" data-max="{{ config('printify.max_mb') }}">
    @include('partials.icon', ['n' => 'cloud', 'w' => 1.6])<b>Seret & taruh file di sini</b><p style="color:var(--mut)">atau</p>
    <button type="button" class="btn s" id="pick">Pilih File</button><input id="fi" type="file" accept=".pdf,.doc,.docx" hidden>
    <div class="prog" hidden><i></i></div><div class="pt" hidden></div>
  </div>
  <div class="err" id="uerr" hidden></div>
  <h2 class="t" style="font-size:22px;margin-top:30px">File yang diunggah</h2>
  @forelse($items as $it)
    <div class="file rv"><span class="pdf">{{ strtoupper(pathinfo($it->original_name, PATHINFO_EXTENSION)) }}</span>
      <div><b>{{ $it->original_name }}</b><small>{{ $it->pages }} Halaman • {{ $it->configured ? $it->specText() : 'Spesifikasi belum diatur' }}</small></div>
      <a class="btn o s" style="margin-left:auto" href="{{ route('flow.spec', $it) }}">Atur</a>
      <form method="POST" action="{{ route('flow.destroy', $it) }}">@csrf @method('DELETE')<button class="x" aria-label="Hapus">⊗</button></form>
    </div>
  @empty
    <p class="sub" style="font-size:15px">Belum ada file.</p>
  @endforelse
  <div class="row" style="justify-content:flex-end">@if($next)<a class="btn" href="{{ $next }}">Selanjutnya</a>@else<button class="btn" disabled>Selanjutnya</button>@endif</div>
</div>
@endsection
