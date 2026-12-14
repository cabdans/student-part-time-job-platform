@extends('layouts.panel')
@section('judul', 'Moderasi Lowongan')
@section('id-halaman', 'ADM-04')
@section('konten')
@php use App\Support\Fmt; use App\Models\Lowongan; @endphp
<div class="page__head"><div><h1>Moderasi Lowongan</h1><p class="muted">Lowongan tampil kepada mahasiswa hanya setelah disetujui.</p></div></div>
<nav class="tabs" aria-label="Status lowongan">
  @foreach (['menunggu_moderasi' => 'Menunggu moderasi', 'publik' => 'Publik', 'ditolak' => 'Ditolak'] as $v => $t)
    <a class="tab" href="{{ route('admin.moderasi.index', ['tab' => $v]) }}" aria-selected="{{ $tab === $v ? 'true' : 'false' }}" style="text-decoration:none">{{ $t }} <span class="tab__count">{{ $jumlah[$v] ?? 0 }}</span></a>
  @endforeach
</nav>
<div class="split split--list">
  <nav class="panel" aria-label="Daftar lowongan" style="gap:6px;padding:10px">
    @forelse ($daftar as $x)
      <a class="md-item {{ $l && $l->id === $x->id ? 'is-active' : '' }}" href="{{ route('admin.moderasi.index', ['tab' => $tab, 'lowongan' => $x->id]) }}" @if($l && $l->id === $x->id) aria-current="true" @endif>
        <span class="cell-title">{{ $x->posisi }}</span><span class="cell-sub">{{ $x->employer->nama() }} · {{ Fmt::tanggal($x->updated_at, true) }}</span></a>
    @empty
      <x-kosong ikon="clipboard-check" :judul="$tab === 'menunggu_moderasi' ? 'Tidak ada lowongan yang menunggu moderasi.' : 'Tidak ada lowongan di kategori ini.'"/>
    @endforelse
  </nav>
  <div style="min-width:0">
    @if ($l)
    <div class="panel" id="panel-tinjau">
      <div class="badges"><x-badge :status="$l->status"/><x-badge :status="$l->employer->user->status_akun" :label="$l->employer->user->terverifikasi() ? 'Employer terverifikasi' : 'Employer ' . $l->employer->user->status_akun"/></div>
      <div><h2>{{ $l->posisi }}</h2><p class="small muted">{{ $l->employer->nama() }} · {{ $l->employer->tipeLabel() }} · #{{ $l->id }}</p></div>
      <dl class="facts">
        <div><dt><x-ikon n="briefcase"/>Jenis · sistem</dt><dd>{{ $l->jenisLabel() }} · {{ $l->sistemLabel() }}</dd></div>
        <div><dt><x-ikon n="map-pin"/>Lokasi</dt><dd>{{ $l->lokasiLabel() }}</dd></div>
        <div><dt><x-ikon n="calendar-clock"/>Jadwal</dt><dd>{{ $l->jadwalLabel() }}</dd></div>
        <div><dt><x-ikon n="hourglass"/>Durasi</dt><dd>{{ $l->durasiLabel() }}</dd></div>
        <div><dt><x-ikon n="timer"/>Beban kerja</dt><dd>{{ $l->bebanLabel() }}</dd></div>
        <div><dt><x-ikon n="wallet"/>Gaji/upah</dt><dd>{{ $l->gajiLabel() }}</dd></div>
      </dl>
      <div class="grid-2"><div class="stack"><h3>Job desk</h3><ul class="small" style="margin:0;padding-left:18px">@foreach (Lowongan::baris($l->job_desk) as $b)<li>{{ $b }}</li>@endforeach</ul></div>
        <div class="stack"><h3>Kriteria</h3><ul class="small" style="margin:0;padding-left:18px">@foreach (Lowongan::baris($l->kriteria) as $b)<li>{{ $b }}</li>@endforeach</ul></div></div>
      <p class="small muted">Batas lamaran {{ Fmt::tanggal($l->batas_lamaran) }}@if($l->alamat_kerja) · {{ $l->alamat_kerja }}@endif</p>
      <hr class="divider">
      @if ($l->status === 'menunggu_moderasi')
        <form method="POST" action="{{ route('admin.moderasi.setujui', $l) }}" class="form" novalidate>
          @csrf
          <div class="field {{ $errors->has('cek') ? 'is-error' : '' }}"><span class="field__label">Daftar periksa moderasi</span><div class="check-list">
            @foreach (['Informasi lengkap dan konsisten', 'Gaji jelas dan wajar', 'Tidak meminta biaya dari pelamar', 'Sesuai lingkup (part-time/proyek pendek)'] as $i => $c)
              <label class="check"><input type="checkbox" name="cek[]" value="{{ $i }}"> {{ $c }}</label>@endforeach</div><x-galat nama="cek"/></div>
          <div class="row"><button class="btn btn--success" type="submit"><x-ikon n="check"/>Setujui</button><button class="btn btn--danger" type="button" data-open="modal-tolak-lowongan"><x-ikon n="x"/>Tolak</button></div>
        </form>
      @elseif ($l->status === 'publik')
        <div class="row"><button class="btn btn--danger" type="button" data-open="modal-tolak-lowongan"><x-ikon n="lock"/>Tutup lowongan</button><span class="small muted">Gunakan bila lowongan publik terbukti melanggar.</span></div>
      @elseif ($l->status === 'ditolak')
        <x-alert tipe="error">Ditolak: {{ $l->alasan_penolakan ?? '—' }}</x-alert>
      @endif
    </div>
    @else
      <div class="panel"><x-kosong ikon="inbox" judul="Pilih lowongan" teks="Detail lowongan tampil di sini."/></div>
    @endif
  </div>
</div>
@endsection
@section('setelah-main')
@if ($l && in_array($l->status, ['menunggu_moderasi', 'publik']))
@php $tutup = $l->status === 'publik'; @endphp
<x-modal id="modal-tolak-lowongan" :judul="$tutup ? 'Tutup lowongan publik?' : 'Tolak lowongan?'" nada="danger" :buka="$errors->has('alasan') || $errors->has('catatan')">
  <p>{{ $tutup ? 'Lowongan tidak lagi tampil kepada mahasiswa.' : 'Employer dapat memperbaiki lowongan lalu mengajukan ulang.' }}</p>
  <form method="POST" action="{{ route('admin.moderasi.tolak', $l) }}" id="form-tolak-lowongan" class="form" novalidate>@csrf
    <x-pilihan nama="alasan" :label="$tutup ? 'Alasan' : 'Alasan penolakan'" wajib kosong="Pilih alasan" :opsi="array_combine($alasan, $alasan)"/>
    <x-teks nama="catatan" label="Catatan" maks="300" hint="Wajib bila alasan Lainnya." style="min-height:70px"/></form>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--danger" type="submit" form="form-tolak-lowongan">{{ $tutup ? 'Tutup lowongan' : 'Tolak' }}</button></x-slot:kaki>
</x-modal>
@endif
@endsection
