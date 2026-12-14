@extends('layouts.mahasiswa')
@section('judul', $lowongan->posisi)
@section('id-halaman', 'MHS-05')
@section('konten')
@php
  use App\Support\Fmt; use App\Models\Lowongan;
  $e = $lowongan->employer; $u = auth()->user();
  $pesanCocok = match ($cocok['tipe']) {
    'flex' => 'Jadwal fleksibel — atur jam kerja bersama Employer.',
    'full' => "Cocok dengan availability Anda ({$cocok['cocok']} dari {$cocok['total']} slot).",
    default => 'Sebagian jadwal di luar availability Anda (' . ($cocok['total'] - $cocok['cocok']) . " dari {$cocok['total']} slot). Pastikan tidak bentrok dengan jadwal kuliah.",
  };
@endphp
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('mahasiswa.lowongan.index') }}">Cari Lowongan</a><span aria-hidden="true">/</span><span aria-current="page">{{ $lowongan->posisi }}</span></nav>
@if ($u->status_akun === 'pending')<x-alert tipe="warning">Akun Anda menunggu verifikasi Admin. Lamaran dapat dikirim setelah akun diverifikasi.</x-alert>@endif
<div class="split">
  <div class="stack" style="gap:20px;min-width:0">
    <header class="panel">
      <div class="badges"><x-badge status="terverifikasi" label="Employer terverifikasi"/><span class="badge badge--success"><x-ikon n="shield-check"/>Lolos moderasi</span>@if($ditutup)<x-badge status="ditutup"/>@endif</div>
      <div style="display:grid;gap:4px"><h1>{{ $lowongan->posisi }}</h1><p class="muted">{{ $e->nama() }} · Tayang {{ Fmt::tanggal($lowongan->dipublikasikan_pada) }}</p></div>
      <dl class="facts">
        <div><dt><x-ikon n="briefcase"/>Jenis · sistem kerja</dt><dd>{{ $lowongan->jenisLabel() }} · {{ $lowongan->sistemLabel() }}</dd></div>
        <div><dt><x-ikon n="map-pin"/>Lokasi</dt><dd>{{ $lowongan->lokasiLabel() }}</dd></div>
        <div><dt><x-ikon n="calendar-clock"/>Jadwal</dt><dd>{{ $lowongan->jadwalLabel() }}</dd></div>
        <div><dt><x-ikon n="hourglass"/>Durasi</dt><dd>{{ $lowongan->durasiLabel() }}</dd></div>
        <div><dt><x-ikon n="timer"/>Beban kerja</dt><dd>{{ $lowongan->bebanLabel() }}</dd></div>
        <div><dt><x-ikon n="wallet"/>Gaji/upah</dt><dd class="tnum">{{ $lowongan->gajiLabel() }}</dd></div>
      </dl>
    </header>
    <section class="panel" aria-labelledby="h-jadwal">
      <div class="panel__head"><h2 id="h-jadwal">Jadwal kerja</h2><x-cocok :c="$cocok"/></div>
      @if ($lowongan->jadwal_fleksibel)
        <p class="muted">Pekerjaan ini tidak terikat slot waktu tertentu. Total beban kerja {{ $lowongan->bebanLabel() }}.</p>
      @else
        <x-grid-slot mode="view" :terpilih="$lowongan->slotKunci()" :banding="$avail"/><x-legenda-banding/>
      @endif
      <p class="small {{ $cocok['tipe'] === 'part' || $cocok['tipe'] === 'none' ? '' : 'muted' }}">{{ $pesanCocok }}</p>
    </section>
    <section class="panel" aria-labelledby="h-jd"><h2 id="h-jd">Job desk</h2><div class="prose"><ul>@foreach (Lowongan::baris($lowongan->job_desk) as $b)<li>{{ $b }}</li>@endforeach</ul></div></section>
    <section class="panel" aria-labelledby="h-kr"><h2 id="h-kr">Kriteria kandidat</h2><div class="prose"><ul>@foreach (Lowongan::baris($lowongan->kriteria) as $b)<li>{{ $b }}</li>@endforeach</ul>
      @if ($lowongan->jenjang_diterima)<p class="small muted">Jenjang yang diterima: {{ implode(', ', $lowongan->jenjang_diterima) }}</p>@endif</div></section>
    <section class="panel" aria-labelledby="h-emp"><h2 id="h-emp">Tentang Employer</h2>
      <dl class="kv"><dt>Nama</dt><dd>{{ $e->nama() }}</dd><dt>Tipe</dt><dd>{{ $e->tipeLabel() }}</dd><dt>Kota</dt><dd>{{ $e->kota }}</dd>
        <dt>Status</dt><dd><x-badge status="terverifikasi"/> <span class="small muted">sejak {{ Fmt::tanggal($e->terverifikasi_pada) }}</span></dd></dl>
      @if ($lowongan->alamat_kerja)<p class="small muted"><x-ikon n="map-pin"/> {{ $lowongan->alamat_kerja }}</p>@endif
    </section>
  </div>
  <aside class="panel sticky hide-on-mobile-bar" aria-label="Ringkasan lamaran">
    <div><div class="xs muted">Gaji/upah</div><div class="job-card__salary" style="font-size:var(--text-xl)">{{ $lowongan->gajiLabel() }}</div></div>
    <dl class="kv"><dt>Batas lamaran</dt><dd>{{ Fmt::tanggal($lowongan->batas_lamaran) }}</dd><dt>Kecocokan jadwal</dt><dd><x-cocok :c="$cocok"/></dd></dl>
    @if ($lamaran)
      <div class="stack"><div class="row"><x-badge :status="$lamaran->status"/><span class="small muted">Anda sudah melamar lowongan ini.</span></div><a class="btn btn--secondary btn--block" href="{{ route('mahasiswa.lamaran.index') }}">Lihat status lamaran</a></div>
    @elseif ($ditutup)
      <x-alert tipe="info">Lowongan ini sudah ditutup dan tidak menerima lamaran baru.</x-alert>
    @elseif ($u->status_akun !== 'terverifikasi')
      <div class="stack"><button class="btn btn--primary btn--block" disabled title="Lamaran dapat dikirim setelah akun Anda diverifikasi Admin.">Lamar sekarang</button><p class="xs muted">Lamaran dapat dikirim setelah akun Anda diverifikasi Admin.</p></div>
    @else
      <a class="btn btn--primary btn--block" href="{{ route('mahasiswa.lamaran.create', $lowongan) }}"><x-ikon n="send"/>Lamar sekarang</a>
    @endif
  </aside>
</div>
<div class="mobile-bar"><div><div class="xs muted">Tutup {{ Fmt::tanggal($lowongan->batas_lamaran, true) }}</div><div class="job-card__salary">{{ $lowongan->gajiLabel() }}</div></div>
  @if ($lamaran)<a class="btn btn--secondary" href="{{ route('mahasiswa.lamaran.index') }}">Lihat status</a>
  @elseif ($ditutup)<x-badge status="ditutup"/>
  @elseif ($u->status_akun !== 'terverifikasi')<button class="btn btn--primary" disabled>Lamar sekarang</button>
  @else<a class="btn btn--primary" href="{{ route('mahasiswa.lamaran.create', $lowongan) }}">Lamar sekarang</a>@endif
</div>
@endsection
