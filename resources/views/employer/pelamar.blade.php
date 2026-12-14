@extends('layouts.panel')
@section('judul', 'Kelola Pelamar')
@section('id-halaman', 'EMP-06')
@section('konten')
@php use App\Support\Fmt; $hitung = $lamaran->countBy('status'); @endphp
<div class="page__head"><div><nav class="breadcrumb"><a href="{{ route('employer.lowongan.index') }}">Lowongan Saya</a><span>/</span><span aria-current="page">Pelamar</span></nav>
  <div class="row"><h1>{{ $lowongan->posisi }}</h1><x-badge :status="$lowongan->status"/></div><p class="muted small">{{ $lamaran->count() }} pelamar · Batas lamaran {{ Fmt::tanggal($lowongan->batas_lamaran) }}</p></div>
  <a class="btn btn--ghost" href="{{ route('employer.lowongan.index') }}"><x-ikon n="arrow-left"/>Kembali ke Lowongan Saya</a></div>
<div class="panel panel--flush">
  @if ($lamaran->isEmpty())
    <x-kosong ikon="users" judul="Belum ada pelamar untuk lowongan ini."/>
  @else
  <div style="padding:0 16px"><div class="tabs" role="tablist" data-tabs="#tabel-pelamar" data-empty="#pl-kosong">
    @foreach (['semua' => 'Semua', 'dikirim' => 'Dikirim', 'ditinjau' => 'Ditinjau', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $v => $t)
      <button type="button" class="tab" role="tab" data-filter="{{ $v }}" data-label="{{ $t }}" aria-selected="{{ $v === 'semua' ? 'true' : 'false' }}">{{ $t }} <span class="tab__count">{{ $v === 'semua' ? $lamaran->count() : ($hitung[$v] ?? 0) }}</span></button>
    @endforeach</div></div>
  <div class="table-wrap" id="tabel-pelamar"><table class="table"><thead><tr><th>Pelamar</th><th>Prodi · jenjang</th><th>Semester</th><th>Kecocokan jadwal</th><th>Verifikasi</th><th>Status</th><th>Dikirim</th></tr></thead><tbody>
    @foreach ($lamaran as $x)
      @php $mh = $x->mahasiswa; @endphp
      <tr class="table__row--clickable {{ $terpilih && $terpilih->id === $x->id ? 'table__row--selected' : '' }}" data-row-status="{{ $x->status }}" data-href="{{ route('employer.pelamar.index', [$lowongan, 'lamaran' => $x->id]) }}" tabindex="0">
        <td><a class="cell-title" style="text-decoration:none;color:inherit" href="{{ route('employer.pelamar.index', [$lowongan, 'lamaran' => $x->id]) }}">{{ $mh->user->name }}</a><div class="cell-sub">{{ $mh->perguruanTinggi->nama }}</div></td>
        <td>{{ $mh->program_studi }} · {{ $mh->jenjang }}</td><td class="tnum">{{ $mh->semester }}</td><td><x-cocok :c="$x->cocok"/></td>
        <td><x-badge :status="$mh->user->status_akun"/></td><td><x-badge :status="$x->status"/></td><td class="tnum">{{ Fmt::tanggal($x->dikirim_pada, true) }}</td></tr>
    @endforeach
  </tbody></table></div>
  <div id="pl-kosong" hidden><div class="empty-state"><p class="empty-state__title">Tidak ada pelamar berstatus <span data-empty-label></span>.</p></div></div>
  <p class="xs muted" style="padding:12px 20px"><x-ikon n="info"/> Klik baris untuk membuka detail. Status Dikirim berubah menjadi Ditinjau saat detail dibuka.</p>
  @endif
</div>
@endsection
@section('setelah-main')
@if ($terpilih)
@php $mh = $terpilih->mahasiswa; $selesai = in_array($terpilih->status, ['diterima', 'ditolak']); @endphp
<dialog class="drawer" id="drawer-pelamar" aria-labelledby="dr-name" data-auto-open data-close-href="{{ route('employer.pelamar.index', $lowongan) }}"><div class="drawer__inner">
  <div class="drawer__head"><span class="avatar">{{ $mh->user->inisial() }}</span><div style="flex:1;min-width:0"><h2 id="dr-name" style="font-size:var(--text-lg)">{{ $mh->user->name }}</h2><p class="xs muted">{{ $mh->perguruanTinggi->nama }} · {{ $mh->program_studi }} ({{ $mh->jenjang }}) · semester {{ $mh->semester }}</p></div>
    <a class="btn btn--ghost btn--icon" href="{{ route('employer.pelamar.index', $lowongan) }}" aria-label="Tutup"><x-ikon n="x"/></a></div>
  <div class="drawer__body">
    <div class="badges"><x-badge :status="$terpilih->status"/><x-badge :status="$mh->user->status_akun" :label="$mh->user->status_akun === 'terverifikasi' ? 'Mahasiswa terverifikasi' : null"/><x-cocok :c="$terpilih->cocok"/></div>
    @if ($mh->user->status_akun === 'kedaluwarsa')<x-alert tipe="warning">Masa verifikasi status mahasiswa pelamar ini telah berakhir.</x-alert>@endif
    <section class="stack"><h3>Pesan</h3><p class="small">{{ $terpilih->pesan }}</p></section>
    <dl class="kv"><dt>Portofolio</dt><dd>@if($terpilih->tautan_portofolio)<a href="{{ $terpilih->tautan_portofolio }}" target="_blank" rel="noopener noreferrer">{{ $terpilih->tautan_portofolio }}</a>@else — @endif</dd>
      <dt>CV</dt><dd>@if($terpilih->cv_file)<a href="{{ route('employer.pelamar.cv', $terpilih) }}" target="_blank" rel="noopener"><x-ikon n="file-text"/> Buka CV (PDF)</a>@else — @endif</dd>
      <dt>Nomor telepon</dt><dd>@if($terpilih->status === 'diterima')<span class="tnum" style="user-select:all">{{ $mh->telepon }}</span>@else<span class="muted" style="font-weight:500"><x-ikon n="lock"/> Nomor telepon tampil setelah pelamar diterima.</span>@endif</dd>
      <dt>Dikirim</dt><dd>{{ \App\Support\Fmt::tanggal($terpilih->dikirim_pada) }}</dd>
      @if ($terpilih->status === 'ditolak' && $terpilih->catatan_employer)<dt>Catatan Anda</dt><dd>{{ $terpilih->catatan_employer }}</dd>@endif</dl>
    <section class="stack"><h3>Availability vs jadwal lowongan</h3>
      @if ($lowongan->jadwal_fleksibel)<p class="small muted">Lowongan berjadwal fleksibel.</p>@else<x-grid-slot mode="view" :terpilih="$lowongan->slotKunci()" :banding="$mh->slotKunci()"/><x-legenda-banding milik="pelamar"/>@endif
      @if ($mh->catatan_availability)<p class="small muted">Catatan pelamar: {{ $mh->catatan_availability }}</p>@endif</section>
    <p class="xs muted"><x-ikon n="shield-check"/> NPM, email kampus, dan dokumen KTM pelamar tidak dibagikan kepada Employer.</p>
  </div>
  @unless ($selesai)
  <div class="drawer__foot"><button class="btn btn--danger" type="button" data-open="modal-tolak">Tolak</button><button class="btn btn--success" type="button" data-open="modal-terima"><x-ikon n="check"/>Terima</button></div>
  @endunless
</div></dialog>
@unless ($selesai)
<x-modal id="modal-terima" judul="Terima pelamar?" nada="success">
  <p>Terima pelamar ini? Nomor telepon pelamar akan ditampilkan setelah konfirmasi.</p>
  <form method="POST" action="{{ route('employer.pelamar.terima', $terpilih) }}" id="form-terima">@csrf</form>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--success" type="submit" form="form-terima">Terima</button></x-slot:kaki>
</x-modal>
<x-modal id="modal-tolak" judul="Tolak pelamar?" nada="danger">
  <p>Tolak pelamar ini? Catatan Anda (opsional) akan terlihat oleh pelamar.</p>
  <form method="POST" action="{{ route('employer.pelamar.tolak', $terpilih) }}" id="form-tolak">@csrf
    <div class="field"><label class="field__label" for="f-catatan_employer">Catatan untuk pelamar</label><textarea class="field__input" id="f-catatan_employer" name="catatan_employer" maxlength="300" style="min-height:70px" placeholder="Contoh: Terima kasih, kami mencari kandidat yang tersedia hari Senin."></textarea></div></form>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--danger" type="submit" form="form-tolak">Tolak</button></x-slot:kaki>
</x-modal>
@endunless
@endif
@endsection
