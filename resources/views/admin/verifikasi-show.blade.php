@extends('layouts.panel')
@section('judul', 'Tinjau Verifikasi')
@section('id-halaman', 'ADM-03')
@section('menu-aktif', 'admin.verifikasi.*')
@section('konten')
@php
  use App\Support\Fmt; use App\Support\Status;
  $mh = $user->mahasiswa; $em = $user->employer;
  $cekList = $user->isMahasiswa()
    ? ['Nama di KTM sesuai data akun', 'NPM di KTM sesuai data akun', 'Bukti aktif untuk semester berjalan', 'Perguruan tinggi sesuai domain email']
    : ['Nama usaha/penanggung jawab sesuai dokumen', 'Dokumen terbaca dan masih berlaku', 'Alamat sesuai dokumen'];
  if ($user->isMahasiswa() && $v->jenis === 're_verifikasi') $cekList = ['Nama di bukti aktif sesuai data akun', 'NPM di bukti aktif sesuai data akun', 'Bukti aktif untuk semester berjalan', 'Status masih aktif (belum lulus/cuti)'];
  $labelDok = ['ktm' => 'KTM', 'bukti' => 'Bukti aktif', 'legalitas' => $em?->tipe === 'perorangan' ? 'Identitas penanggung jawab' : 'Dokumen legalitas'];
  $pertama = array_key_first($dokumen);
@endphp
<div class="page__head"><div><nav class="breadcrumb"><a href="{{ route('admin.verifikasi.index', ['peran' => $user->peran]) }}">Verifikasi Akun</a><span>/</span><span aria-current="page">{{ $user->name }}</span></nav>
  <h1>{{ $user->name }}</h1><div class="badges"><x-badge :status="$v->status"/><span class="badge badge--neutral">{{ ucfirst($user->peran) }} · {{ $v->jenis === 'awal' ? 'Awal' : 'Re-verifikasi' }}</span><x-badge :status="$user->status_akun" :label="'Akun: ' . Status::BADGE[$user->status_akun][2]"/></div></div></div>
<div class="split split--half">
  <div class="stack" style="gap:16px;min-width:0">
    <section class="panel"><h2>Data pengaju</h2>
      @if ($mh)
        <dl class="kv"><dt>Nama</dt><dd>{{ $user->name }}</dd>
          <dt>Email kampus</dt><dd>{{ $user->email }} @if($mh->perguruanTinggi->cocokDomain($user->email))<span class="badge badge--success"><x-ikon n="check"/>Domain cocok</span>@else<span class="badge badge--error">Domain tidak cocok</span>@endif</dd>
          <dt>Perguruan tinggi</dt><dd>{{ $mh->perguruanTinggi->nama }}</dd><dt>Program studi</dt><dd>{{ $mh->program_studi }} ({{ $mh->jenjang }})</dd>
          <dt>Semester · angkatan</dt><dd>{{ $mh->semester }} · {{ $mh->tahun_angkatan }}</dd><dt>NPM</dt><dd class="tnum">{{ $mh->npm ?? '—' }}</dd>
          <dt>Cek duplikasi NPM</dt><dd>@if($duplikat)<span class="badge badge--error">NPM ini juga digunakan oleh akun lain di perguruan tinggi yang sama.</span>@else<span class="badge badge--success"><x-ikon n="check"/>Tidak ada duplikasi</span>@endif</dd>
          <dt>Jenis bukti aktif</dt><dd>{{ Status::BUKTI_AKTIF[$v->jenis_bukti_aktif] ?? '—' }}</dd>
          <dt>Berlaku sampai (saat ini)</dt><dd>{{ Fmt::tanggal($mh->berlaku_sampai) }}</dd></dl>
      @else
        <dl class="kv"><dt>Nama usaha</dt><dd>{{ $em->nama() }}</dd><dt>Tipe</dt><dd>{{ $em->tipeLabel() }}</dd><dt>Penanggung jawab</dt><dd>{{ $user->name }}{{ $em->jabatan ? ' (' . $em->jabatan . ')' : '' }}</dd>
          <dt>Email</dt><dd>{{ $user->email }}</dd><dt>Telepon</dt><dd>{{ $em->telepon }}</dd><dt>Kota</dt><dd>{{ $em->kota }}</dd><dt>Alamat</dt><dd>{{ $em->alamat ?? '—' }}</dd>
          <dt>NIB</dt><dd>{{ $em->nib ?? '— (Perorangan)' }}</dd><dt>Situs web</dt><dd>{{ $em->situs_web ?? '—' }}</dd>
          @if ($em->deskripsi_kebutuhan)<dt>Kebutuhan</dt><dd>{{ $em->deskripsi_kebutuhan }}</dd>@endif</dl>
      @endif
    </section>
    <section class="panel"><h2>Keputusan</h2>
      @if ($v->status !== 'pending')
        <x-alert :tipe="$v->status === 'ditolak' ? 'error' : 'success'">Pengajuan ini sudah {{ $v->status }} pada {{ Fmt::tanggal($v->diputuskan_pada) }}@if($v->pemeriksa) oleh {{ $v->pemeriksa->user->name }}@endif.@if($v->alasan_penolakan) Alasan: {{ $v->alasan_penolakan }}{{ $v->catatan ? ' — ' . $v->catatan : '' }}.@endif</x-alert>
      @else
      <form method="POST" action="{{ route('admin.verifikasi.putuskan', $v) }}" id="form-keputusan" class="form" novalidate data-keputusan
        data-nama="{{ $user->name }}" data-batas="{{ $periode ? Fmt::tanggal($periode->batas_berlaku) : '' }}" data-mahasiswa="{{ $mh ? 1 : 0 }}">
        @csrf
        <div class="field {{ $errors->has('cek') ? 'is-error' : '' }}"><span class="field__label">Daftar periksa</span><div class="check-list">
          @foreach ($cekList as $i => $c)<label class="check"><input type="checkbox" name="cek[]" value="{{ $i }}" @checked(in_array((string) $i, (array) old('cek', [])))> {{ $c }}</label>@endforeach
          @if ($mh)<label class="check"><input type="checkbox" name="pddikti" value="1"> <span>Cek manual di laman publik PDDikti <span class="xs muted">(opsional; data mungkin tidak mutakhir)</span></span></label>@endif
        </div><x-galat nama="cek"/></div>
        <div class="field"><span class="field__label">Keputusan <span class="req">*</span></span><div class="checks">
          <label class="chip-check"><input type="radio" name="keputusan" value="setujui" @checked(old('keputusan', 'setujui') === 'setujui')><span>Setujui</span></label>
          <label class="chip-check"><input type="radio" name="keputusan" value="tolak" @checked(old('keputusan') === 'tolak')><span>Tolak</span></label></div></div>
        <div data-bagian-tolak class="stack" @if(old('keputusan') !== 'tolak') hidden @endif>
          <x-pilihan nama="alasan" label="Alasan penolakan" wajib kosong="Pilih alasan" :opsi="array_combine($alasan, $alasan)"/>
          <x-teks nama="catatan" label="Catatan" maks="300" hint="Wajib bila alasan Lainnya. Tampil kepada pengguna." style="min-height:70px"/>
        </div>
        @if ($mh && $periode)<p class="small" data-bagian-setuju @if(old('keputusan') === 'tolak') hidden @endif><x-ikon n="calendar-clock"/> Berlaku sampai <strong>{{ Fmt::tanggal($periode->batas_berlaku) }}</strong> (batas periode {{ $periode->nama }})</p>@endif
        <div class="row" style="justify-content:flex-end"><a class="btn btn--ghost" href="{{ route('admin.verifikasi.index', ['peran' => $user->peran]) }}">Kembali</a><button class="btn btn--primary" type="button" data-buka-keputusan>Simpan keputusan</button></div>
      </form>
      @endif
    </section>
  </div>
  <section class="panel sticky" aria-labelledby="doc-t"><h2 id="doc-t">Dokumen</h2>
    @if ($dokumen)
      <div class="tabs" role="tablist">@foreach ($dokumen as $k => $p)<button type="button" class="tab" role="tab" data-dok="{{ $k }}" aria-selected="{{ $k === $pertama ? 'true' : 'false' }}">{{ $labelDok[$k] }}</button>@endforeach</div>
      @foreach ($dokumen as $k => $p)
        @php $url = route('admin.verifikasi.dokumen', [$v, $k]); $pdf = str_ends_with(strtolower($p), '.pdf'); @endphp
        <div class="doc-frame" data-dok-panel="{{ $k }}" @if($k !== $pertama) hidden @endif>
          @if ($pdf)<iframe src="{{ $url }}#toolbar=0&navpanes=0" title="{{ $labelDok[$k] }}" loading="lazy"></iframe>@else<img src="{{ $url }}" alt="{{ $labelDok[$k] }} milik {{ $user->name }}" draggable="false" oncontextmenu="return false">@endif
          <div class="doc-frame__wm">HANYA UNTUK VERIFIKASI<br>Student Part-Time Job Platform</div></div>
      @endforeach
      <p class="xs muted"><x-ikon n="lock"/> Dokumen tidak disimpan di cache browser dan hanya dapat dibuka Admin.</p>
    @else
      <x-kosong ikon="file-text" judul="Tidak ada dokumen" teks="Pengajuan ini tidak memuat dokumen."/>
    @endif
  </section>
</div>
<x-modal id="modal-keputusan" judul="Simpan keputusan?">
  <p data-teks-keputusan></p>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--primary" type="submit" form="form-keputusan" data-tombol-keputusan>Simpan</button></x-slot:kaki>
</x-modal>
@endsection
