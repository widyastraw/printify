@php $L = ['Upload Dokumen', 'Spesifikasi', 'Ringkasan', 'Checkout']; @endphp
<div class="steps">@foreach($L as $i => $l)@if($i)<div class="ln"></div>@endif<div class="st {{ $i + 1 === $n ? 'on' : '' }}"><i>{{ $i + 1 < $n ? '✓' : $i + 1 }}</i>{{ $l }}</div>@endforeach</div>
