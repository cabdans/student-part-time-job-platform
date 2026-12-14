@extends('layouts.publik')
@section('judul', 'Registrasi Employer')
@section('id-halaman', 'EMP-01')
@section('kelas-halaman', 'page--medium')
@section('konten')
@php $tipe = old('tipe', 'perusahaan'); @endphp
<div class="panel">
  <x-stepper :langkah="['Akun', 'Verifikasi email', 'Dokumen', 'Tinjauan Admin']" :aktif="0"/>
  <div class="stack" style="gap:4px"><h1>Daftar sebagai Employer</h1><p class="muted small">Untuk UMKM, startup, perusahaan, atau perorangan yang merekrut mahasiswa. <span class="req">*</span> wajib diisi.</p></div>
  <form method="POST" action="{{ route('daftar.employer.store') }}" class="form" novalidate data-employer-reg>
    @csrf
    <fieldset class="field" style="border:0;padding:0;margin:0"><legend class="field__label" style="margin-bottom:8px">Tipe Employer <span class="req">*</span></legend>
      <div class="radio-cards">
        @foreach (['umkm' => ['UMKM', 'Usaha mikro, kecil, menengah'], 'startup' => ['Startup', 'Perusahaan rintisan'], 'perusahaan' => ['Perusahaan', 'Badan usaha lain'], 'perorangan' => ['Perorangan', 'Pemberi kerja individu']] as $v => [$t, $d])
          <label class="radio-card"><input type="radio" name="tipe" value="{{ $v }}" @checked($tipe === $v)><span><b>{{ $t }}</b><span class="xs muted">{{ $d }}</span></span></label>
        @endforeach
      </div><x-galat nama="tipe"/></fieldset>
    <div class="grid-2">
      <x-input nama="nama_usaha" label="Nama usaha/organisasi" maxlength="100" placeholder="Contoh: Bimbel Cerdas Prima" hint="Wajib untuk UMKM, Startup, dan Perusahaan."/>
      <x-input nama="name" label="Nama penanggung jawab" wajib maxlength="100" autocomplete="name"/>
      <x-input nama="jabatan" label="Jabatan" maxlength="50" placeholder="Contoh: HR Officer"/>
      <x-input nama="email" label="Email" type="email" wajib autocomplete="email"/>
      <x-input nama="telepon" label="Nomor telepon" type="tel" wajib inputmode="numeric" placeholder="08xxxxxxxxxx"/>
      <x-pilihan nama="kota" label="Kota" wajib kosong="Pilih kota" :opsi="array_combine(\App\Support\Status::KOTA, \App\Support\Status::KOTA)"/>
      <x-input nama="password" label="Kata sandi" type="password" wajib minlength="8" autocomplete="new-password" hint="Minimal 8 karakter, memuat huruf dan angka."/>
      <x-input nama="password_confirmation" label="Konfirmasi kata sandi" type="password" wajib autocomplete="new-password"/>
    </div>
    <div class="field {{ $errors->has('persetujuan') ? 'is-error' : '' }}"><label class="check"><input type="checkbox" name="persetujuan" value="1" @checked(old('persetujuan')) required> <span>Saya menyetujui syarat penggunaan dan pemrosesan data sesuai Kebijakan Privasi.</span></label><x-galat nama="persetujuan"/></div>
    <button class="btn btn--primary btn--block" type="submit">Daftar</button>
    <p class="small">Sudah punya akun? <a href="{{ route('masuk') }}">Masuk</a></p>
  </form>
</div>
@endsection
