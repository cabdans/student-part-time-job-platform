@extends('layouts.mahasiswa')
@section('judul', 'Profil & Availability')
@section('id-halaman', 'MHS-08')
@section('konten')
@php use App\Support\Fmt; $sel = old('slot', $m->slotKunci()); @endphp
<div class="page__head"><div><h1>Profil & Availability</h1><p class="muted">Availability dipakai untuk filter jadwal dan dibagikan ke Employer saat Anda melamar.</p></div></div>
<div class="split split--profile">
  <section class="panel" aria-label="Profil">
    <div class="row" style="gap:14px"><span class="avatar" style="width:52px;height:52px;font-size:var(--text-lg)">{{ $user->inisial() }}</span><div><h2>{{ $user->name }}</h2><p class="small muted">{{ $m->perguruanTinggi->nama }}</p></div></div>
    <dl class="kv"><dt>Program studi</dt><dd>{{ $m->program_studi ?? '—' }}</dd><dt>Jenjang · semester</dt><dd>{{ $m->jenjang ?? '—' }} · semester {{ $m->semester ?? '—' }}</dd>
      <dt>NPM</dt><dd class="tnum">{{ Fmt::npmSamar($m->npm) }}</dd><dt>Status akun</dt><dd><x-badge :status="$user->status_akun"/></dd>
      <dt>Berlaku sampai</dt><dd>{{ $user->status_akun === 'terverifikasi' ? Fmt::tanggal($m->berlaku_sampai) : '—' }}</dd></dl>
  </section>
  <form method="POST" action="{{ route('mahasiswa.profil.update') }}" class="panel form" novalidate>
    @csrf @method('PUT')
    <div class="panel__head"><h2>Availability kerja</h2><div class="row"><button type="button" class="btn btn--ghost btn--sm" data-slot-aksi="akhir-pekan" data-target="#grid-avail">Pilih semua akhir pekan</button><button type="button" class="btn btn--ghost btn--sm" data-slot-aksi="kosongkan" data-target="#grid-avail">Kosongkan</button></div></div>
    @if (! $sel)<x-alert tipe="info">Isi availability terlebih dahulu agar filter jadwal dapat digunakan.</x-alert>@endif
    <div class="field {{ $errors->has('slot') ? 'is-error' : '' }}"><span class="field__label sr-only">Slot availability</span><x-grid-slot nama="slot" :terpilih="$sel" label="Availability" id="grid-avail"/><x-galat nama="slot"/></div>
    <div class="legend"><span><i style="background:var(--color-primary-600)"></i>Tersedia untuk bekerja</span><span><i style="background:var(--color-neutral-100)"></i>Ada kuliah/tidak tersedia</span></div>
    <x-teks nama="catatan_availability" label="Catatan tambahan untuk Employer" maks="200" :nilai="$m->catatan_availability" style="min-height:70px"/>
    <p class="small muted"><x-ikon n="info"/> Perbarui availability setiap awal semester mengikuti jadwal kuliah baru.</p>
    <div class="row" style="justify-content:flex-end">@if (! in_array($user->status_akun, ['kedaluwarsa', 'ditolak']))<a class="btn btn--ghost" href="{{ route('mahasiswa.lowongan.index') }}">Kembali ke pencarian</a>@endif<button class="btn btn--primary" type="submit">Simpan</button></div>
  </form>
</div>
@endsection
