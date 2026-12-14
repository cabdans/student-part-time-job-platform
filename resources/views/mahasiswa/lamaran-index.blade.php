@extends('layouts.mahasiswa')
@section('judul', 'Lamaran Saya')
@section('id-halaman', 'MHS-07')
@section('konten')
@php use App\Support\Fmt; $hitung = $lamaran->countBy('status'); @endphp
<div class="page__head"><div><h1>Lamaran Saya</h1><p class="muted">Status lamaran diperbarui oleh Employer.</p></div>
  @if (auth()->user()->status_akun === 'terverifikasi' || auth()->user()->status_akun === 'pending')<a class="btn btn--secondary" href="{{ route('mahasiswa.lowongan.index') }}"><x-ikon n="search"/>Cari lowongan</a>@endif</div>
<div class="panel panel--flush">
  @if ($lamaran->isEmpty())
    <x-kosong ikon="send" judul="Belum ada lamaran" teks="Belum ada lamaran. Mulai cari lowongan yang sesuai jadwal Anda."><a class="btn btn--primary" href="{{ route('mahasiswa.lowongan.index') }}">Cari lowongan</a></x-kosong>
  @else
    <div style="padding:0 16px"><div class="tabs" role="tablist" data-tabs="#tabel-lamaran" data-empty="#lm-kosong">
      @foreach (['semua' => 'Semua', 'dikirim' => 'Dikirim', 'ditinjau' => 'Ditinjau', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $v => $t)
        <button type="button" class="tab" role="tab" data-filter="{{ $v }}" data-label="{{ $t }}" aria-selected="{{ $v === 'semua' ? 'true' : 'false' }}">{{ $t }} <span class="tab__count">{{ $v === 'semua' ? $lamaran->count() : ($hitung[$v] ?? 0) }}</span></button>
      @endforeach</div></div>
    <div class="table-wrap" id="tabel-lamaran"><table class="table table--stack"><thead><tr><th>Posisi</th><th>Employer</th><th>Dikirim</th><th>Status</th><th><span class="sr-only">Aksi</span></th></tr></thead><tbody>
      @foreach ($lamaran as $x)
        <tr data-row-status="{{ $x->status }}"><td><div class="cell-title">{{ $x->lowongan->posisi }}</div>
          @if ($x->status === 'diterima')<div class="cell-sub" style="color:var(--color-success-800)">Employer akan menghubungi Anda melalui nomor telepon yang dicantumkan.</div>
          @elseif ($x->status === 'ditolak' && $x->catatan_employer)<div class="cell-sub">Catatan Employer: {{ $x->catatan_employer }}</div>@endif</td>
          <td>{{ $x->lowongan->employer->nama() }}</td><td class="tnum">{{ Fmt::tanggal($x->dikirim_pada, true) }}</td><td><x-badge :status="$x->status"/></td>
          <td>@if (! in_array(auth()->user()->status_akun, ['kedaluwarsa', 'ditolak']))<a class="btn btn--ghost btn--sm" href="{{ route('mahasiswa.lowongan.show', $x->lowongan) }}">Lihat lowongan</a>@endif</td></tr>
      @endforeach
    </tbody></table></div>
    <div id="lm-kosong" hidden><div class="empty-state"><p class="empty-state__title">Tidak ada lamaran berstatus <span data-empty-label></span>.</p></div></div>
  @endif
</div>
@endsection
