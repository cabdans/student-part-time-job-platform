@props(['nama'])
@error($nama)<p class="field__error" id="{{ str_replace(['.', '[', ']'], '-', $nama) }}-err"><x-ikon n="circle-alert"/><span>{{ $message }}</span></p>@enderror
