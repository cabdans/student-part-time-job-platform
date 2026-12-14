@extends('layouts.panel')
@section('judul', 'Verifikasi Akun')
@section('id-halaman', 'ADM-02')
@section('konten')
@php use App\Support\Fmt; @endphp
<div class="page__head"><div><h1>Verifikasi Akun</h1><p class="muted">Pengajuan verifikasi awal dan re-verifikasi per semester.</p></div></div>
<div class="panel panel--flush">
  <div style="padding:0 16px"><nav class="tabs" aria-label="Peran">
    @foreach (['mahasiswa' => 'Mahasiswa', 'employer' => 'Employer'] as $v => $t)
      <a class="tab" href="{{ route('admin.verifikasi.index', ['peran' => $v]) }}" aria-selected="{{ $peran === $v ? 'true' : 'false' }}" style="text-decoration:none">{{ $t }} <span class="tab__count">{{ $jumlah[$v] ?? 0 }}</span></a>
    @endforeach</nav></div>
  <form method="GET" class="row" style="padding:14px 16px 0">
    <input type="hidden" name="peran" value="{{ $peran }}">
    <div class="input-prefix" style="flex:1;min-width:200px"><span><x-ikon n="search"/></span><input class="field__input" name="q" type="search" value="{{ $cari }}" placeholder="Cari nama atau email" aria-label="Cari nama atau email"></div>
    <select class="field__input" name="status" style="width:auto" aria-label="Status pengajuan" data-autosubmit>
      @foreach (['pending' => 'Status: pending', 'disetujui' => 'Status: disetujui', 'ditolak' => 'Status: ditolak', '' => 'Semua status'] as $v => $t)<option value="{{ $v }}" @selected($status === $v)>{{ $t }}</option>@endforeach</select>
    <select class="field__input" name="jenis" style="width:auto" aria-label="Jenis pengajuan" data-autosubmit>
      @foreach (['' => 'Semua jenis', 'awal' => 'Awal', 're_verifikasi' => 'Re-verifikasi'] as $v => $t)<option value="{{ $v }}" @selected($jenis === $v)>{{ $t }}</option>@endforeach</select>
    <button class="btn btn--secondary" type="submit">Terapkan</button>
  </form>
  @if ($daftar->isEmpty())
    <x-kosong ikon="circle-check" judul="Tidak ada pengajuan verifikasi yang menunggu."/>
  @else
  <div class="table-wrap" style="margin-top:12px"><table class="table"><thead><tr><th>Nama</th><th>Asal</th><th>Jenis</th><th>Diajukan</th><th>Menunggu</th><th>Status</th><th></th></tr></thead><tbody>
    @foreach ($daftar as $v)
      @php $u = $v->user; @endphp
      <tr><td><div class="cell-title">{{ $u->name }}</div><div class="cell-sub">{{ $u->email }}</div></td>
        <td>{{ $u->isMahasiswa() ? $u->mahasiswa->perguruanTinggi->nama : $u->employer->tipeLabel() . ' · ' . $u->employer->nama() }}</td>
        <td>{{ $v->jenis === 'awal' ? 'Awal' : 'Re-verifikasi' }}</td><td class="tnum">{{ Fmt::tanggal($v->diajukan_pada, true) }}</td>
        <td class="tnum">{{ $v->status === 'pending' ? (int) $v->diajukan_pada->diffInDays(now()) . ' hari' : '—' }}</td><td><x-badge :status="$v->status"/></td>
        <td><a class="btn btn--{{ $v->status === 'pending' ? 'primary' : 'ghost' }} btn--sm" href="{{ route('admin.verifikasi.show', $v) }}">{{ $v->status === 'pending' ? 'Tinjau' : 'Lihat' }}</a></td></tr>
    @endforeach
  </tbody></table></div>@endif
</div>
@endsection
