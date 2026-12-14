@props(['l', 'cocok' => null, 'tautan' => null])
<article class="job-card">
  <div class="badges"><x-badge status="terverifikasi" label="Employer terverifikasi"/>@if($cocok)<x-cocok :c="$cocok"/>@endif</div>
  <h3 class="job-card__title">@if($tautan)<a href="{{ $tautan }}">{{ $l->judul() }}</a>@else{{ $l->judul() }}@endif</h3>
  <p class="job-card__employer">{{ $l->employer->nama() }}</p>
  <ul class="job-card__meta">
    <li><x-ikon n="briefcase"/>{{ $l->jenisLabel() }} · {{ $l->sistemLabel() }}</li>
    <li><x-ikon n="map-pin"/>{{ $l->lokasiLabel() }}</li>
    <li><x-ikon n="calendar-clock"/>{{ $l->jadwalLabel() }}</li>
    <li><x-ikon n="hourglass"/>{{ $l->durasiLabel() }} · {{ $l->bebanLabel() }}</li>
  </ul>
  <div class="job-card__footer"><span class="job-card__salary">{{ $l->gajiLabel() }}</span>
    <span class="job-card__date">Tutup {{ \App\Support\Fmt::tanggal($l->batas_lamaran, true) }}@if($l->dipublikasikan_pada) · Tayang {{ \App\Support\Fmt::tanggal($l->dipublikasikan_pada, true) }}@endif</span></div>
</article>
