@props(['tipe' => 'info'])
@php $ik = ['info' => 'info', 'success' => 'circle-check', 'warning' => 'triangle-alert', 'error' => 'circle-alert'][$tipe]; @endphp
<div {{ $attributes->merge(['class' => "alert alert--$tipe"]) }} role="{{ $tipe === 'error' ? 'alert' : 'status' }}"><x-ikon :n="$ik"/><div>{{ $slot }}</div>@isset($aksi){{ $aksi }}@endisset</div>
