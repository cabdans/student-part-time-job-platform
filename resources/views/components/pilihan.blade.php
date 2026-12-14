@props(['nama', 'label', 'opsi', 'wajib' => false, 'hint' => null, 'nilai' => null, 'kosong' => null, 'id' => null])
@php $id = $id ?? 'f-' . $nama; $err = $errors->has($nama); $v = (string) old($nama, $nilai); @endphp
<div class="field {{ $err ? 'is-error' : '' }}">
  <label class="field__label" for="{{ $id }}">{{ $label }}@if($wajib) <span class="req" aria-hidden="true">*</span>@endif</label>
  <select class="field__input" id="{{ $id }}" name="{{ $nama }}" @if($wajib) required @endif @if($err) aria-invalid="true" aria-describedby="{{ $nama }}-err" @endif {{ $attributes }}>
    @if($kosong)<option value="">{{ $kosong }}</option>@endif
    @foreach ($opsi as $k => $t)
      @if (is_iterable($t))<optgroup label="{{ $k }}">@foreach ($t as $k2 => $t2)<option value="{{ $k2 }}" @selected($v === (string) $k2)>{{ $t2 }}</option>@endforeach</optgroup>
      @else<option value="{{ $k }}" @selected($v === (string) $k)>{{ $t }}</option>@endif
    @endforeach
  </select>
  @if($hint)<p class="field__hint">{{ $hint }}</p>@endif
  <x-galat :nama="$nama"/>
</div>
