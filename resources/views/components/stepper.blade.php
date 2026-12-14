@props(['langkah', 'aktif'])
<ol class="stepper" aria-label="Langkah">
  @foreach ($langkah as $i => $l)
    <li class="{{ $i < $aktif ? 'is-done' : ($i === $aktif ? 'is-active' : '') }}" @if($i === $aktif) aria-current="step" @endif><span>{{ $l }}</span></li>
  @endforeach
</ol>
