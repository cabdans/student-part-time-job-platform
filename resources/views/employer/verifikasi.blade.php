@extends('layouts.panel')
@section('judul', 'Verifikasi Akun')
@section('id-halaman', 'EMP-02')
@section('konten')
@php
  use App\Support\Fmt;
  $s = $user->status_akun; $per = $e->tipe === 'perorangan';
  $kartu = match (true) {
    $s === 'terverifikasi' => ['success', 'badge-check', 'Akun Employer terverifikasi', 'Terverifikasi sejak ' . Fmt::tanggal($e->terverifikasi_pada) . '. Anda sudah dapat mempublikasikan lowongan.'],
    $s === 'ditolak' => ['error', 'circle-x', 'Verifikasi ditolak', 'Alasan: ' . ($terakhir?->alasan_penolakan ?? '—') . ($terakhir?->catatan ? ' — ' . $terakhir->catatan : '') . '. Perbaiki lalu unggah ulang dokumen.'],
    $terakhir !== null => ['warning', 'clock', 'Menunggu verifikasi Admin', 'Dokumen diterima pada ' . Fmt::tanggal($terakhir->diajukan_pada) . '. Lowongan dapat disimpan sebagai draft, tetapi belum dapat dipublikasikan.'],
    default => ['warning', 'upload', 'Lengkapi dokumen verifikasi', 'Unggah dokumen di bawah agar Admin dapat memverifikasi akun Anda.'],
  };
@endphp
@if ($onboarding)<div class="panel"><x-stepper :langkah="['Akun', 'Verifikasi email', 'Dokumen', 'Tinjauan Admin']" :aktif="2"/></div>@endif
<div class="page__head"><div><h1>Verifikasi Akun</h1><p class="muted">Lowongan hanya dapat dipublikasikan oleh Employer yang terverifikasi.</p></div></div>
<section class="panel"><div class="status-hero"><div class="status-hero__icon tone-{{ $kartu[0] }}"><x-ikon :n="$kartu[1]"/></div>
  <div class="stack" style="gap:6px"><div class="row"><x-badge :status="$s"/><span class="small muted">{{ $e->nama() }} · {{ $e->tipeLabel() }}</span></div><h2>{{ $kartu[2] }}</h2><p class="muted">{{ $kartu[3] }}</p></div></div></section>
@if ($bolehKirim)
<section class="panel">
  <div><h2>Dokumen verifikasi</h2><p class="small muted">Tipe Employer: <strong>{{ $e->tipeLabel() }}</strong></p></div>
  <x-alert tipe="info">Lowongan dapat disusun sebagai draft sebelum akun terverifikasi, tetapi tidak dapat dipublikasikan.</x-alert>
  <form method="POST" action="{{ route('employer.verifikasi.store') }}" enctype="multipart/form-data" class="form" novalidate>
    @csrf
    <div class="grid-2">
      @unless ($per)<x-input nama="nib" label="NIB (Nomor Induk Berusaha)" wajib inputmode="numeric" :nilai="$e->nib" hint="13 digit angka (format perlu dicek ke ketentuan OSS)."/>@endunless
      <x-input nama="situs_web" label="Situs web/media sosial" type="url" :nilai="$e->situs_web" placeholder="https://"/>
    </div>
    <x-teks nama="alamat" label="Alamat usaha" wajib :nilai="$e->alamat" maks="300" style="min-height:80px"/>
    @if ($per)
      <x-unggah nama="dokumen" label="Dokumen identitas penanggung jawab" hint="JPG/PDF · maks. 2 MB · disarankan diberi watermark"/>
      <x-teks nama="deskripsi_kebutuhan" label="Deskripsi kebutuhan" :nilai="$e->deskripsi_kebutuhan" maks="300" style="min-height:80px"/>
    @else
      <x-unggah nama="dokumen" label="Dokumen legalitas (NIB/akta/surat keterangan usaha)"/>
    @endif
    <div class="row" style="justify-content:flex-end"><a class="btn btn--ghost" href="{{ route('employer.dashboard') }}">Ke Dashboard</a><button class="btn btn--primary" type="submit"><x-ikon n="send"/>Kirim untuk diverifikasi</button></div>
  </form>
</section>
@endif
@endsection
