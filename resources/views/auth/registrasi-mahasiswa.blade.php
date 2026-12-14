@extends('layouts.publik')
@section('judul', 'Registrasi Mahasiswa')
@section('id-halaman', 'MHS-01')
@section('kelas-halaman', 'page--medium')
@section('konten')
<div class="panel">
  <x-stepper :langkah="['Akun', 'Verifikasi email', 'Data & dokumen', 'Tinjauan Admin']" :aktif="0"/>
  <div class="stack" style="gap:4px"><h1>Daftar sebagai Mahasiswa</h1><p class="muted small">Khusus mahasiswa aktif D3, D4, dan S1. <span class="req">*</span> wajib diisi.</p></div>
  <form method="POST" action="{{ route('daftar.mahasiswa.store') }}" class="form" novalidate>
    @csrf
    <x-input nama="name" label="Nama lengkap" wajib minlength="3" maxlength="100" autocomplete="name" placeholder="Sesuai KTM"/>
    <x-pilihan nama="perguruan_tinggi_id" label="Perguruan tinggi" wajib kosong="Pilih perguruan tinggi" :opsi="$opsiPt"
      hint="Perguruan tinggi Anda belum terdaftar? Hubungi Admin agar kampus dan domain emailnya ditambahkan." :data-domain-src="$domainPt->toJson()"/>
    <x-input nama="email" label="Email kampus" type="email" wajib autocomplete="email" placeholder="nama@kampus.ac.id" hint="Gunakan email kampus. Email pribadi tidak diterima." data-domain-hint/>
    <div class="grid-2">
      <x-input nama="password" label="Kata sandi" type="password" wajib minlength="8" autocomplete="new-password" hint="Minimal 8 karakter, memuat huruf dan angka."/>
      <x-input nama="password_confirmation" label="Konfirmasi kata sandi" type="password" wajib autocomplete="new-password"/>
    </div>
    <div class="field {{ $errors->has('persetujuan') ? 'is-error' : '' }}"><label class="check"><input type="checkbox" name="persetujuan" value="1" @checked(old('persetujuan')) required> <span>Saya menyetujui pemrosesan data pribadi sesuai Kebijakan Privasi (UU No. 27 Tahun 2022).</span></label><x-galat nama="persetujuan"/></div>
    <button class="btn btn--primary btn--block" type="submit">Daftar</button>
    <p class="small">Sudah punya akun? <a href="{{ route('masuk') }}">Masuk</a></p>
  </form>
</div>
@endsection
