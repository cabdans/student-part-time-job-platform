@props(['nama', 'label', 'wajib' => true, 'terima' => '.jpg,.jpeg,.png,.pdf', 'hint' => 'JPG, PNG, atau PDF · maks. 2 MB'])
@php $err = $errors->has($nama); @endphp
<div class="field {{ $err ? 'is-error' : '' }}">
  <span class="field__label">{{ $label }}@if($wajib) <span class="req" aria-hidden="true">*</span>@endif</span>
  <label class="dropzone" for="f-{{ $nama }}"><x-ikon n="upload"/><span class="small"><strong>Pilih file</strong> atau seret ke sini</span><span class="xs muted">{{ $hint }}</span>
    <input type="file" id="f-{{ $nama }}" name="{{ $nama }}" accept="{{ $terima }}" @if($wajib) required @endif aria-label="{{ $label }}"></label>
  <div class="dropzone__out"></div>
  <x-galat :nama="$nama"/>
</div>
