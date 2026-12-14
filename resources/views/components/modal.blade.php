@props(['id', 'judul', 'nada' => null, 'ikon' => null, 'buka' => false])
@php $ik = $ikon ?? ['danger' => 'triangle-alert', 'success' => 'circle-check'][$nada] ?? 'info'; @endphp
<dialog class="modal" id="{{ $id }}" aria-labelledby="{{ $id }}-t" @if($buka) data-auto-open @endif>
  <div class="modal__header"><span class="modal__icon {{ $nada ? 'modal__icon--' . $nada : '' }}"><x-ikon :n="$ik"/></span><h2 id="{{ $id }}-t" style="font-size:var(--text-lg);padding-top:8px">{{ $judul }}</h2></div>
  <div class="modal__body">{{ $slot }}</div>
  <div class="modal__footer">{{ $kaki }}</div>
</dialog>
