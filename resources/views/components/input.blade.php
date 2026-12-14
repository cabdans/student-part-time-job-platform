@props(['nama', 'label', 'type' => 'text', 'wajib' => false, 'hint' => null, 'nilai' => null, 'id' => null])
@php $id = $id ?? 'f-' . $nama; $err = $errors->has($nama); @endphp
<div class="field {{ $err ? 'is-error' : '' }}">
  <label class="field__label" for="{{ $id }}">{{ $label }}@if($wajib) <span class="req" aria-hidden="true">*</span>@endif</label>
  <input class="field__input" id="{{ $id }}" name="{{ $nama }}" type="{{ $type }}" @if($type !== 'password') value="{{ old($nama, $nilai) }}" @endif
    @if($wajib) required @endif @if($err) aria-invalid="true" aria-describedby="{{ $nama }}-err" @endif {{ $attributes }}>
  @if($hint)<p class="field__hint">{{ $hint }}</p>@endif
  <x-galat :nama="$nama"/>
</div>
