@props(['status', 'label' => null])
@php $b = \App\Support\Status::BADGE[$status] ?? ['neutral', 'info', $status]; @endphp
<span {{ $attributes->merge(['class' => 'badge badge--' . $b[0]]) }}><x-ikon :n="$b[1]"/>{{ $label ?? $b[2] }}</span>
