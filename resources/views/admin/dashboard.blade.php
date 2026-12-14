@extends('layouts.panel')
@section('judul', 'Dashboard Admin')
@section('id-halaman', 'ADM-01')
@section('konten')
@php use App\Support\Fmt; @endphp
<div class="page__head"><div><span class="eyebrow">Admin</span><h1>Dashboard</h1>
  <p class="muted">@if($periode)Periode aktif: {{ $periode->nama }} · verifikasi berlaku sampai {{ Fmt::tanggal($periode->batas_berlaku) }}@else Belum ada periode semester aktif. <a href="{{ route('admin.eligibilitas.index') }}">Atur periode</a>@endif</p></div></div>
<div class="grid-4">@foreach ($statistik as [$lab, $n, $ik, $url])<a class="stat" href="{{ $url }}"><span class="stat__value">{{ $n }}</span><span class="stat__label"><x-ikon :n="$ik"/>{{ $lab }}</span></a>@endforeach</div>
<div class="grid-2">
  <section class="panel panel--flush"><div class="panel__head" style="padding:16px 20px 0"><h2>Verifikasi terlama</h2><a class="small" href="{{ route('admin.verifikasi.index') }}">Lihat antrean</a></div>
    <div class="table-wrap"><table class="table"><thead><tr><th>Pengaju</th><th>Diajukan</th><th></th></tr></thead><tbody>
      @forelse ($antreanV as $v)
        <tr><td><div class="cell-title">{{ $v->user->name }}</div><div class="cell-sub">{{ ucfirst($v->user->peran) }} · {{ $v->jenis === 'awal' ? 'Awal' : 'Re-verifikasi' }}</div></td><td class="tnum">{{ Fmt::tanggal($v->diajukan_pada, true) }}</td><td><a class="btn btn--ghost btn--sm" href="{{ route('admin.verifikasi.show', $v) }}">Tinjau</a></td></tr>
      @empty <tr><td colspan="3" class="muted">Tidak ada antrean.</td></tr> @endforelse
    </tbody></table></div></section>
  <section class="panel panel--flush"><div class="panel__head" style="padding:16px 20px 0"><h2>Moderasi terlama</h2><a class="small" href="{{ route('admin.moderasi.index') }}">Lihat antrean</a></div>
    <div class="table-wrap"><table class="table"><thead><tr><th>Lowongan</th><th>Diajukan</th><th></th></tr></thead><tbody>
      @forelse ($antreanM as $l)
        <tr><td><div class="cell-title">{{ $l->posisi }}</div><div class="cell-sub">{{ $l->employer->nama() }}</div></td><td class="tnum">{{ Fmt::tanggal($l->updated_at, true) }}</td><td><a class="btn btn--ghost btn--sm" href="{{ route('admin.moderasi.index', ['lowongan' => $l->id]) }}">Tinjau</a></td></tr>
      @empty <tr><td colspan="3" class="muted">Tidak ada antrean.</td></tr> @endforelse
    </tbody></table></div></section>
</div>
@endsection
