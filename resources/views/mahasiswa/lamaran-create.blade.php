@extends('layouts.mahasiswa')
@section('judul', 'Lamar ' . $lowongan->posisi)
@section('id-halaman', 'MHS-06')
@section('konten')
@php use App\Support\Fmt; $e = $lowongan->employer; $u = auth()->user(); @endphp
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('mahasiswa.lowongan.index') }}">Cari Lowongan</a><span>/</span><a href="{{ route('mahasiswa.lowongan.show', $lowongan) }}">{{ $lowongan->posisi }}</a><span>/</span><span aria-current="page">Lamar</span></nav>
<div class="page__head"><div><h1>Lamar: {{ $lowongan->posisi }}</h1><p class="muted small">Periksa data yang akan dibagikan, lalu kirim lamaran.</p></div></div>
<div class="split">
  <div class="stack" style="gap:16px;min-width:0">
    @if ($halangan)<x-alert :tipe="$halangan[0]">{!! $halangan[1] !!}</x-alert>@endif
    <form method="POST" action="{{ route('mahasiswa.lamaran.store', $lowongan) }}" enctype="multipart/form-data" class="panel form" id="form-lamaran" novalidate>
      @csrf
      <fieldset style="border:0;padding:0;margin:0;display:grid;gap:16px" @disabled($halangan)>
      <h2>Lamaran Anda</h2>
      <x-teks nama="pesan" label="Pesan singkat" wajib maks="1000" minlength="50" placeholder="Ceritakan pengalaman yang relevan dan kecocokan jadwal Anda."/>
      <div class="grid-2">
        <x-input nama="tautan_portofolio" label="Tautan portofolio" type="url" placeholder="https://" hint="Opsional. Diawali https://"/>
        <x-input nama="telepon" label="Nomor telepon" type="tel" wajib inputmode="numeric" :nilai="$m->telepon" placeholder="08xxxxxxxxxx" hint="Tampil ke Employer hanya setelah Anda diterima."/>
      </div>
      <x-unggah nama="cv" label="CV (opsional)" :wajib="false" terima=".pdf" hint="PDF · maks. 2 MB"/>
      <div class="field {{ $errors->has('persetujuan') ? 'is-error' : '' }}"><label class="check"><input type="checkbox" name="persetujuan" value="1" required @checked(old('persetujuan'))> <span>Saya setuju data di samping dibagikan kepada Employer lowongan ini.</span></label><x-galat nama="persetujuan"/></div>
      <div class="row" style="justify-content:flex-end"><a class="btn btn--ghost" href="{{ route('mahasiswa.lowongan.show', $lowongan) }}">Batal</a><button class="btn btn--primary" type="button" data-open="modal-kirim"><x-ikon n="send"/>Kirim lamaran</button></div>
      </fieldset>
    </form>
  </div>
  <aside class="stack sticky" style="gap:16px">
    <section class="panel" aria-label="Ringkasan lowongan">
      <div class="badges"><x-badge status="terverifikasi" label="Employer terverifikasi"/><x-cocok :c="$cocok"/></div>
      <h2>{{ $lowongan->posisi }}</h2><p class="muted small">{{ $e->nama() }}</p>
      <dl class="kv"><dt>Jadwal</dt><dd>{{ $lowongan->jadwalLabel() }}</dd><dt>Lokasi</dt><dd>{{ $lowongan->lokasiLabel() }}</dd><dt>Gaji/upah</dt><dd>{{ $lowongan->gajiLabel() }}</dd></dl>
    </section>
    <section class="panel" aria-labelledby="share-t"><h2 id="share-t" style="font-size:var(--text-md)">Data yang dibagikan ke Employer</h2>
      <dl class="kv"><dt>Nama</dt><dd>{{ $u->name }}</dd><dt>Perguruan tinggi</dt><dd>{{ $m->perguruanTinggi->nama }}</dd><dt>Program studi</dt><dd>{{ $m->program_studi }} ({{ $m->jenjang }})</dd>
        <dt>Semester</dt><dd>{{ $m->semester }}</dd><dt>Status verifikasi</dt><dd><x-badge :status="$u->status_akun"/></dd></dl>
      <div><div class="xs muted" style="margin-bottom:6px">Availability</div><x-grid-slot mode="view" :terpilih="$m->slotKunci()" mini label="Availability"/></div>
      <p class="xs muted"><x-ikon n="lock"/> NPM, email kampus, dan dokumen KTM tidak dibagikan.</p></section>
  </aside>
</div>
<x-modal id="modal-kirim" judul="Kirim lamaran?">
  <p>Kirim lamaran ke {{ $e->nama() }}? Lamaran yang sudah dikirim tidak dapat diubah.</p>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--primary" type="submit" form="form-lamaran">Kirim</button></x-slot:kaki>
</x-modal>
@endsection
