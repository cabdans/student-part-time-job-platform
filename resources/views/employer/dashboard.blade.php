@extends('layouts.panel')
@section('judul', 'Dashboard Employer')
@section('id-halaman', 'EMP-03')
@section('konten')
@php use App\Support\Fmt; @endphp
@if ($user->status_akun === 'pending')<x-alert tipe="warning">Akun Anda menunggu verifikasi Admin. Lowongan dapat disimpan sebagai draft, tetapi belum dapat dipublikasikan.</x-alert>@endif
@if ($user->status_akun === 'ditolak')<x-alert tipe="error">Verifikasi akun ditolak. Lihat alasan dan ajukan ulang di halaman Verifikasi Akun.<x-slot:aksi><a class="btn btn--sm btn--secondary" href="{{ route('employer.verifikasi.show') }}">Verifikasi Akun</a></x-slot:aksi></x-alert>@endif
<div class="page__head"><div><span class="eyebrow">{{ $e->nama() }}</span><h1>Dashboard</h1></div>@if ($user->status_akun !== 'ditolak')<a class="btn btn--primary" href="{{ route('employer.lowongan.create') }}"><x-ikon n="plus"/>Buat Lowongan</a>@endif</div>
<div class="grid-4">@foreach ($statistik as [$lab, $n, $ik, $url])<a class="stat" href="{{ $url }}"><span class="stat__value">{{ $n }}</span><span class="stat__label"><x-ikon :n="$ik"/>{{ $lab }}</span></a>@endforeach</div>
<section class="panel panel--flush"><div class="panel__head" style="padding:16px 20px 0"><h2>Lowongan terbaru</h2><a class="small" href="{{ route('employer.lowongan.index') }}">Lihat semua</a></div>
  @if ($terbaru->isEmpty())
    <x-kosong ikon="list" judul="Belum ada lowongan" teks="Belum ada lowongan. Buat lowongan pertama Anda."><a class="btn btn--primary" href="{{ route('employer.lowongan.create') }}">Buat Lowongan</a></x-kosong>
  @else
  <div class="table-wrap"><table class="table"><thead><tr><th>Posisi</th><th>Status</th><th>Pelamar</th><th>Batas</th><th><span class="sr-only">Aksi</span></th></tr></thead><tbody>
    @foreach ($terbaru as $l)
      <tr><td><div class="cell-title">{{ $l->judul() }}</div><div class="cell-sub">{{ $l->jenisLabel() }} · {{ $l->sistemLabel() }}</div></td><td><x-badge :status="$l->status"/></td><td class="tnum">{{ $l->lamaran_count }}</td><td class="tnum">{{ Fmt::tanggal($l->batas_lamaran, true) }}</td>
        <td>@if (in_array($l->status, ['publik', 'ditutup']))<a class="btn btn--ghost btn--sm" href="{{ route('employer.pelamar.index', $l) }}">Kelola pelamar</a>@else<a class="btn btn--ghost btn--sm" href="{{ route('employer.lowongan.edit', $l) }}">Ubah</a>@endif</td></tr>
    @endforeach
  </tbody></table></div>@endif
</section>
@endsection
