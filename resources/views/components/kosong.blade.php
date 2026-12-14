@props(['ikon' => 'inbox', 'judul', 'teks' => null, 'ditolak' => false])
<div class="empty-state {{ $ditolak ? 'empty-state--denied' : '' }}"><div class="empty-state__icon"><x-ikon :n="$ikon"/></div><p class="empty-state__title">{{ $judul }}</p>
  @if ($teks)<p>{{ $teks }}</p>@endif
  @if (trim($slot))<div class="row">{{ $slot }}</div>@endif
</div>
