@extends('layouts.mahasiswa')
@section('judul', 'Cari Lowongan')
@section('id-halaman', 'MHS-04')
@section('konten')
@php $u = auth()->user(); $sisa = $m->berlaku_sampai ? (int) today()->diffInDays($m->berlaku_sampai, false) : null; @endphp
@if ($u->status_akun === 'pending')
  <x-alert tipe="warning">Akun Anda menunggu verifikasi Admin. Anda dapat mencari lowongan, tetapi belum dapat melamar.<x-slot:aksi><a class="btn btn--sm btn--secondary" href="{{ route('mahasiswa.status.show') }}">Lihat status</a></x-slot:aksi></x-alert>
@elseif ($u->status_akun === 'terverifikasi' && $sisa !== null && $sisa <= 14)
  <x-alert tipe="warning">Masa verifikasi berakhir dalam {{ $sisa }} hari. Unggah bukti aktif semester berikutnya agar akses melamar tidak terputus.<x-slot:aksi><a class="btn btn--sm btn--secondary" href="{{ route('mahasiswa.status.show') }}">Verifikasi ulang</a></x-slot:aksi></x-alert>
@endif
<div class="page__head"><div><h1>Cari Lowongan</h1><p class="muted">Part-time dan proyek pendek dari Employer terverifikasi.</p></div></div>
<form method="GET" action="{{ route('mahasiswa.lowongan.index') }}" id="form-cari">
<input type="hidden" name="f" value="1">
<div class="row" role="search" style="flex-wrap:nowrap;margin-bottom:20px">
  <label class="sr-only" for="f-q">Kata kunci</label>
  <div class="input-prefix" style="flex:1;min-width:0"><span><x-ikon n="search"/></span><input class="field__input" id="f-q" name="q" type="search" maxlength="100" value="{{ $f['q'] }}" placeholder="Posisi, Employer, atau kata kunci (mis. tutor)"></div>
  <button class="btn btn--primary" type="submit">Cari</button>
  <button class="btn btn--secondary filter-open" type="button" style="display:none" aria-expanded="false"><x-ikon n="sliders-horizontal"/>Filter</button>
</div>
<div class="split split--filter">
  <aside class="panel filter-panel sticky" aria-label="Filter lowongan">
    <div class="form">
      <div class="field"><label class="field__label" for="f-lokasi">Lokasi</label>
        <select class="field__input" id="f-lokasi" name="lokasi" data-autosubmit><option value="">Semua lokasi</option>
          @foreach ($kota as $k)<option @selected($f['lokasi'] === $k)>{{ $k }}</option>@endforeach<option value="remote" @selected($f['lokasi'] === 'remote')>Remote</option></select></div>
      <fieldset class="field" style="border:0;padding:0;margin:0"><legend class="field__label" style="margin-bottom:6px">Jenis kerja</legend><div class="checks">
        @foreach (\App\Support\Status::JENIS_KERJA as $v => $t)<label class="check"><input type="checkbox" name="jenis[]" value="{{ $v }}" data-autosubmit @checked(in_array($v, $f['jenis']))> {{ $t }}</label>@endforeach</div></fieldset>
      <fieldset class="field" style="border:0;padding:0;margin:0"><legend class="field__label" style="margin-bottom:6px">Sistem kerja</legend><div class="checks">
        @foreach (\App\Support\Status::SISTEM_KERJA as $v => $t)<label class="check"><input type="checkbox" name="sistem[]" value="{{ $v }}" data-autosubmit @checked(in_array($v, $f['sistem']))> {{ $t }}</label>@endforeach</div></fieldset>
      <hr class="divider">
      <label class="toggle"><input type="checkbox" name="cocok" value="1" data-autosubmit @checked($f['cocok']) @disabled(! $avail)><span><strong>Hanya yang cocok dengan availability saya</strong><br><span class="xs muted">Semua slot kerja harus ada di availability Anda.</span></span></label>
      <div class="stack" style="gap:6px"><div class="row row--between"><span class="field__label">Availability saya</span><a class="small" href="{{ route('mahasiswa.profil.edit') }}">Ubah</a></div>
        @if ($avail)<x-grid-slot mode="view" :terpilih="$avail" mini label="Availability"/>@else<p class="small muted">Isi availability terlebih dahulu agar filter jadwal dapat digunakan.</p>@endif</div>
      <a class="btn btn--ghost btn--sm" href="{{ route('mahasiswa.lowongan.index') }}"><x-ikon n="refresh-cw"/>Reset filter</a>
      <noscript><button class="btn btn--secondary btn--sm" type="submit">Terapkan filter</button></noscript>
    </div>
  </aside>
  <section class="stack" aria-labelledby="hasil-t" style="min-width:0">
    <div class="row row--between"><h2 id="hasil-t" class="sr-only">Hasil pencarian</h2><p class="small muted" aria-live="polite">{{ $lowongan->total() ? $lowongan->total() . ' lowongan ditemukan' : '' }}</p>
      <label class="row small" for="f-urut" style="gap:6px">Urutkan <select id="f-urut" name="urut" class="field__input" style="width:auto;min-height:36px;padding:4px 10px" data-autosubmit>
        <option value="terbaru" @selected($f['urut'] === 'terbaru')>Terbaru</option><option value="gaji" @selected($f['urut'] === 'gaji')>Gaji tertinggi</option><option value="batas" @selected($f['urut'] === 'batas')>Batas lamaran terdekat</option></select></label></div>
    <div class="job-list">
      @forelse ($lowongan as $l)
        <x-kartu-lowongan :l="$l" :cocok="$l->cocok" :tautan="route('mahasiswa.lowongan.show', $l)"/>
      @empty
        <div class="panel"><x-kosong ikon="search-x" judul="Tidak ada lowongan yang sesuai" teks="Tidak ada lowongan yang sesuai dengan filter dan availability Anda. Coba ubah filter atau perbarui availability.">
          <a class="btn btn--secondary" href="{{ route('mahasiswa.lowongan.index', ['f' => 1, 'cocok' => 0]) }}">Reset filter</a><a class="btn btn--primary" href="{{ route('mahasiswa.profil.edit') }}">Ubah availability</a></x-kosong></div>
      @endforelse
    </div>
    {{ $lowongan->links() }}
  </section>
</div>
</form>
@endsection
