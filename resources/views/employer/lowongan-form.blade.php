@extends('layouts.panel')
@section('judul', $l->exists ? 'Ubah Lowongan' : 'Buat Lowongan')
@section('id-halaman', 'EMP-04')
@section('menu-aktif', $l->exists ? 'employer.lowongan.index' : 'employer.lowongan.create')
@section('konten')
@php
  use App\Support\Status; use App\Http\Controllers\Employer\LowonganController as LC;
  $ada = session()->hasOldInput();
  $jadwalSel = $ada ? (array) old('jadwal', []) : $jadwal;
  $fleks = $ada ? (bool) old('jadwal_fleksibel') : (bool) $l->jadwal_fleksibel;
  $jenjang = $ada ? (array) old('jenjang_diterima', []) : ($l->jenjang_diterima ?? []);
  $jenis = old('jenis_kerja', $l->jenis_kerja); $sistem = old('sistem_kerja', $l->sistem_kerja);
  $publik = $l->exists && $l->status === 'publik';
  $galatField = collect($errors->keys())->map(fn ($k) => explode('.', $k)[0])->unique()->values();
@endphp
<div class="page__head"><div><nav class="breadcrumb"><a href="{{ route('employer.lowongan.index') }}">Lowongan Saya</a><span>/</span><span aria-current="page">Formulir</span></nav>
  <div class="row"><h1>{{ $l->exists ? 'Ubah Lowongan' : 'Buat Lowongan' }}</h1>@if($l->exists)<x-badge :status="$l->status"/>@endif</div></div></div>
@if (! $user->terverifikasi())<x-alert tipe="info">Akun belum terverifikasi. Lowongan dapat disimpan sebagai draft, tetapi publikasi memerlukan verifikasi. <a href="{{ route('employer.verifikasi.show') }}">Lihat status verifikasi</a></x-alert>@endif
@if ($publik)<x-alert tipe="warning">Lowongan ini sedang publik. Perubahan akan ditinjau ulang oleh Admin sebelum tampil kembali.</x-alert>@endif
@if ($l->exists && $l->status === 'ditolak' && $l->alasan_penolakan)<x-alert tipe="error">Ditolak Admin: {{ $l->alasan_penolakan }}. Perbaiki lalu publikasikan ulang.</x-alert>@endif
<form method="POST" action="{{ $l->exists ? route('employer.lowongan.update', $l) : route('employer.lowongan.store') }}" id="form-lowongan" class="split" novalidate
  data-lowongan-form data-employer="{{ $e->nama() }}" data-terverifikasi="{{ $user->terverifikasi() ? 1 : 0 }}" @if($publik) data-konfirmasi-publik @endif>
  @csrf @if ($l->exists) @method('PUT') @endif
  <div class="panel form" style="min-width:0">
    @if ($errors->any())
      <div class="alert alert--error errors-summary" role="alert" id="ringkasan-galat" tabindex="-1"><x-ikon n="circle-alert"/><div>
        <strong>{{ session('af1') ? 'Lowongan belum dapat dipublikasikan. Lengkapi ' . $galatField->count() . ' informasi wajib berikut:' : 'Periksa kembali isian berikut:' }}</strong>
        <ul>@foreach ($galatField as $k)<li><a href="#f-{{ $k }}">{{ LC::LABEL[$k] ?? $k }}</a></li>@endforeach</ul></div></div>
    @endif
    <section class="form__section"><h2 class="form__section-title">A. Posisi & job desk <small>US3 AC 1</small></h2>
      <x-input nama="posisi" label="Posisi" wajib minlength="5" maxlength="80" :nilai="$l->posisi" placeholder="Contoh: Tutor Matematika SMP"/>
      <x-teks nama="job_desk" label="Job desk" wajib maks="2000" :nilai="$l->job_desk" placeholder="Satu tugas per baris"/>
    </section>
    <section class="form__section"><h2 class="form__section-title">B. Jenis & sistem kerja <small>US2 AC 7</small></h2>
      <div class="grid-2">
        <div class="field {{ $errors->has('jenis_kerja') ? 'is-error' : '' }}"><span class="field__label" id="f-jenis_kerja" tabindex="-1">Jenis kerja <span class="req">*</span></span><div class="checks">
          @foreach (Status::JENIS_KERJA as $v => $t)<label class="chip-check"><input type="radio" name="jenis_kerja" value="{{ $v }}" @checked($jenis === $v)><span>{{ $t }}</span></label>@endforeach</div><x-galat nama="jenis_kerja"/></div>
        <div class="field {{ $errors->has('sistem_kerja') ? 'is-error' : '' }}"><span class="field__label" id="f-sistem_kerja" tabindex="-1">Sistem kerja <span class="req">*</span></span><div class="checks">
          @foreach (Status::SISTEM_KERJA as $v => $t)<label class="chip-check"><input type="radio" name="sistem_kerja" value="{{ $v }}" @checked($sistem === $v)><span>{{ $t }}</span></label>@endforeach</div><x-galat nama="sistem_kerja"/></div>
      </div>
    </section>
    <section class="form__section"><h2 class="form__section-title">C. Lokasi <small>US3 AC 2</small></h2>
      <div class="grid-2">
        <x-pilihan nama="kota" label="Kota" wajib kosong="Pilih kota" :nilai="$l->kota" :opsi="array_combine(Status::KOTA, Status::KOTA)" hint="Untuk Remote, isi kota domisili Employer."/>
        <x-input nama="alamat_kerja" label="Alamat/area kerja" maxlength="150" :nilai="$l->alamat_kerja" placeholder="Jalan, kecamatan" hint="Wajib untuk On-site dan Hybrid. Format: jalan, kecamatan."/>
      </div>
    </section>
    <section class="form__section"><h2 class="form__section-title">D. Jadwal kerja <small>US3 AC 3</small></h2>
      <p class="small muted">Pilih slot kerja. Grid sama dengan availability mahasiswa agar bisa dicocokkan.</p>
      <div class="field {{ $errors->has('jadwal') ? 'is-error' : '' }}"><span class="field__label" id="f-jadwal" tabindex="-1">Slot jadwal <span class="req">*</span></span>
        <x-grid-slot nama="jadwal" :terpilih="$jadwalSel" label="Jadwal kerja" :nonaktif="$fleks" id="grid-jadwal"/><x-galat nama="jadwal"/></div>
      <label class="check"><input type="checkbox" name="jadwal_fleksibel" value="1" id="f-jadwal_fleksibel" @checked($fleks)> <span><strong>Jadwal fleksibel</strong> — pekerja mengatur jam sendiri (umumnya proyek remote).</span></label>
    </section>
    <section class="form__section"><h2 class="form__section-title">E. Durasi & beban kerja <small>US3 AC 4–5</small></h2>
      <div class="grid-2">
        <div class="field {{ $errors->has('durasi_nilai') || $errors->has('durasi_satuan') ? 'is-error' : '' }}"><label class="field__label" for="f-durasi_nilai">Durasi pekerjaan <span class="req">*</span></label>
          <div class="input-group"><input class="field__input" id="f-durasi_nilai" name="durasi_nilai" type="number" min="1" max="180" value="{{ old('durasi_nilai', $l->durasi_nilai) }}">
            <select class="field__input" id="f-durasi_satuan" name="durasi_satuan" aria-label="Satuan durasi">@foreach (['hari', 'minggu', 'bulan'] as $s)<option value="{{ $s }}" @selected(old('durasi_satuan', $l->durasi_satuan) === $s)>{{ $s }}</option>@endforeach</select></div>
          <p class="field__hint">Maksimal 6 bulan.</p><x-galat nama="durasi_nilai"/><x-galat nama="durasi_satuan"/></div>
        <x-input nama="beban_kerja_jam_minggu" label="Beban kerja (jam/minggu)" type="number" wajib min="1" max="40" :nilai="$l->beban_kerja_jam_minggu" hint="Tidak boleh melebihi total jam slot terpilih."/>
      </div>
    </section>
    <section class="form__section"><h2 class="form__section-title">F. Gaji/upah <small>US3 AC 6</small></h2>
      <div class="grid-3">
        <div class="field {{ $errors->has('gaji_min') ? 'is-error' : '' }}"><label class="field__label" for="f-gaji_min">Gaji minimum <span class="req">*</span></label><div class="input-prefix"><span>Rp</span><input class="field__input" id="f-gaji_min" name="gaji_min" type="number" min="1000" value="{{ old('gaji_min', $l->gaji_min) }}" placeholder="50000"></div><x-galat nama="gaji_min"/></div>
        <div class="field {{ $errors->has('gaji_maks') ? 'is-error' : '' }}"><label class="field__label" for="f-gaji_maks">Gaji maksimum</label><div class="input-prefix"><span>Rp</span><input class="field__input" id="f-gaji_maks" name="gaji_maks" type="number" min="0" value="{{ old('gaji_maks', $l->gaji_maks) }}" placeholder="Opsional"></div><x-galat nama="gaji_maks"/></div>
        <x-pilihan nama="satuan_gaji" label="Satuan gaji" wajib :nilai="$l->satuan_gaji" :opsi="Status::SATUAN_GAJI"/>
      </div>
      <p class="xs muted">Gaji wajib berupa angka. Teks seperti "nego" tidak diterima agar lowongan mudah dibandingkan.</p>
    </section>
    <section class="form__section"><h2 class="form__section-title">G. Kriteria kandidat <small>US3 AC 7</small></h2>
      <x-teks nama="kriteria" label="Kriteria kandidat" wajib maks="1000" :nilai="$l->kriteria" placeholder="Satu kriteria per baris"/>
      <fieldset class="field" style="border:0;padding:0;margin:0"><legend class="field__label" style="margin-bottom:6px">Jenjang yang diterima <span class="xs muted">(kosong = semua)</span></legend><div class="checks">
        @foreach (['D3', 'D4', 'S1'] as $j)<label class="check"><input type="checkbox" name="jenjang_diterima[]" value="{{ $j }}" @checked(in_array($j, $jenjang))> {{ $j }}</label>@endforeach</div></fieldset>
    </section>
    <section class="form__section"><h2 class="form__section-title">H. Batas lamaran</h2>
      <x-input nama="batas_lamaran" label="Batas lamaran" type="date" wajib :nilai="$l->batas_lamaran?->toDateString()" :min="today()->addDay()->toDateString()" :max="today()->addDays(60)->toDateString()" hint="Paling cepat besok, paling lambat 60 hari dari hari ini."/>
    </section>
    <div class="row" style="justify-content:flex-end;border-top:1px solid var(--color-neutral-200);padding-top:16px">
      <a class="btn btn--ghost" href="{{ route('employer.lowongan.index') }}">Batal</a>
      @if (! $l->exists || in_array($l->status, ['draft', 'ditolak']))<button class="btn btn--secondary" type="submit" name="aksi" value="draft"><x-ikon n="file-pen"/>Simpan draft</button>@endif
      <button class="btn btn--primary" type="submit" name="aksi" value="publikasi" id="lw-publikasi"><x-ikon n="send"/>Publikasikan</button>
    </div>
  </div>
  <aside class="stack sticky" style="gap:10px"><span class="eyebrow">Pratinjau card</span><div id="lw-preview"></div><p class="xs muted">Tampilan ini sama dengan card di hasil pencarian mahasiswa (format K14).</p></aside>
</form>
<x-modal id="modal-af2" judul="Publikasi ditolak" nada="danger" :buka="(bool) session('af2')">
  <p>Akun Employer Anda belum terverifikasi. Lowongan telah disimpan sebagai draft. Selesaikan proses verifikasi untuk mempublikasikannya.</p>
  <x-slot:kaki><a class="btn btn--ghost" href="{{ route('employer.lowongan.index', ['tab' => 'draft']) }}">Lihat draft</a><a class="btn btn--primary" href="{{ route('employer.verifikasi.show') }}">Selesaikan verifikasi</a></x-slot:kaki>
</x-modal>
<x-modal id="modal-ubah-publik" judul="Kirim ulang untuk moderasi?">
  <p>Perubahan pada lowongan yang sudah publik akan ditinjau ulang oleh Admin sebelum tampil kembali. Lanjutkan?</p>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--primary" type="button" data-konfirmasi-kirim>Lanjutkan</button></x-slot:kaki>
</x-modal>
@endsection
