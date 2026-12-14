@extends('layouts.publik')
@section('judul', 'Verifikasi Status Mahasiswa')
@section('id-halaman', 'MHS-03')
@section('kelas-halaman', 'page--medium')
@section('konten')
<div class="panel">
  <x-stepper :langkah="['Akun', 'Verifikasi email', 'Data & dokumen', 'Tinjauan Admin']" :aktif="2"/>
  <div class="stack" style="gap:4px"><h1>Verifikasi status mahasiswa</h1>
    <p class="muted small">Email kampus membuktikan Anda punya akun kampus, tetapi belum membuktikan status aktif semester ini. Admin memeriksa data berikut secara manual.</p></div>
  @if (auth()->user()->status_akun === 'ditolak')
    <x-alert tipe="error">Pengajuan sebelumnya ditolak. Perbaiki data sesuai alasan di halaman <a href="{{ route('mahasiswa.status.show') }}">Status Akses</a>, lalu kirim ulang.</x-alert>
  @endif
</div>
<form method="POST" action="{{ route('mahasiswa.verifikasi.store') }}" enctype="multipart/form-data" class="form" novalidate>
  @csrf
  <section class="panel"><h2>Data akademik</h2>
    <div class="grid-2">
      <x-input nama="npm" label="NPM" wajib inputmode="numeric" placeholder="Contoh: 2410500377" hint="Hanya angka. Dipakai sebagai pengenal dan pencegah akun ganda; disimpan terenkripsi."/>
      <x-input nama="program_studi" label="Program studi" wajib :nilai="$m->program_studi" maxlength="100" placeholder="Contoh: Sistem Informasi"/>
      <x-pilihan nama="jenjang" label="Jenjang" wajib kosong="Pilih jenjang" :nilai="$m->jenjang" :opsi="['D3' => 'D3', 'D4' => 'D4', 'S1' => 'S1']"/>
      <div class="grid-2">
        <x-input nama="semester" label="Semester saat ini" type="number" wajib min="1" max="14" :nilai="$m->semester"/>
        <x-input nama="tahun_angkatan" label="Tahun angkatan" type="number" wajib :min="$tahun - 7" :max="$tahun" :nilai="$m->tahun_angkatan"/>
      </div>
    </div>
  </section>
  <section class="panel"><h2>Dokumen</h2>
    <x-alert tipe="info">NPM dan dokumen hanya dapat dilihat Admin untuk keperluan verifikasi dan tidak pernah ditampilkan kepada Employer.</x-alert>
    <div class="grid-2">
      <x-unggah nama="ktm" label="Kartu Tanda Mahasiswa (KTM)"/>
      <div class="stack">
        <x-pilihan nama="jenis_bukti_aktif" label="Jenis bukti aktif" wajib kosong="Pilih jenis bukti" :opsi="\App\Support\Status::BUKTI_AKTIF" hint="Bukti pembayaran UKT tidak diterima karena memuat data keuangan pribadi."/>
        <x-unggah nama="bukti_aktif" label="File bukti aktif"/>
      </div>
    </div>
    <div class="field {{ $errors->has('keaslian') ? 'is-error' : '' }}"><label class="check"><input type="checkbox" name="keaslian" value="1" required> <span>Saya menyatakan data dan dokumen yang diunggah benar dan milik saya sendiri.</span></label><x-galat nama="keaslian"/></div>
    @if ($errors->any())<x-alert tipe="error">Periksa kembali isian yang ditandai merah. File yang sudah dipilih perlu dipilih ulang.</x-alert>@endif
    <div class="row" style="justify-content:flex-end"><button class="btn btn--primary" type="submit"><x-ikon n="send"/>Kirim untuk diverifikasi</button></div>
  </section>
</form>
@endsection
