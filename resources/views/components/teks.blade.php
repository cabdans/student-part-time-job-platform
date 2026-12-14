@props(['nama', 'label', 'wajib' => false, 'hint' => null, 'nilai' => null, 'id' => null, 'maks' => null])
@php $id = $id ?? 'f-' . $nama; $err = $errors->has($nama); @endphp
<div class="field {{ $err ? 'is-error' : '' }}">
  <label class="field__label" for="{{ $id }}">{{ $label }}@if($wajib) <span class="req" aria-hidden="true">*</span>@endif</label>
  <textarea class="field__input" id="{{ $id }}" name="{{ $nama }}" @if($wajib) required @endif @if($maks) maxlength="{{ $maks }}" data-counter @endif
    @if($err) aria-invalid="true" aria-describedby="{{ $nama }}-err" @endif {{ $attributes }}>{{ old($nama, $nilai) }}</textarea>
  @if($hint)<p class="field__hint">{{ $hint }}</p>@endif
  <x-galat :nama="$nama"/>
</div>
