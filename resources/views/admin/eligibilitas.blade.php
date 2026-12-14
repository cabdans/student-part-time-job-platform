@extends('layouts.panel')
@section('judul', 'Monitoring Eligibilitas')
@section('id-halaman', 'ADM-05')
@section('konten')
@php use App\Support\Fmt; @endphp
@if ($errors->has('alasan') || $errors->has('catatan'))<x-alert tipe="error">Pencabutan verifikasi gagal: {{ $errors->first('alasan') ?: $errors->first('catatan') }} Buka kembali tombol Cabut verifikasi lalu lengkapi alasan.</x-alert>@endif
<div class="page__head"><div><h1>Monitoring Eligibilitas</h1><p class="muted">Tanpa integrasi PDDikti/kampus: masa berlaku verifikasi mengikuti periode semester.</p></div></div>
<form method="POST" action="{{ route('admin.eligibilitas.periode') }}" class="panel form" novalidate>
  @csrf
  <div class="panel__head"><h2>Periode semester aktif</h2><button class="btn btn--primary btn--sm" type="submit">Simpan periode</button></div>
  <div class="grid-4">
    <x-input nama="nama" label="Nama periode" wajib maxlength="50" :nilai="$periode?->nama" placeholder="Semester Genap 2026/2027"/>
    <x-input nama="tanggal_mulai" label="Tanggal mulai" type="date" wajib :nilai="$periode?->tanggal_mulai?->toDateString()"/>
    <x-input nama="batas_berlaku" label="Batas berlaku verifikasi" type="date" wajib :nilai="$periode?->batas_berlaku?->toDateString()"/>
    <x-input nama="hari_pengingat" label="Hari pengingat" type="number" wajib min="1" max="30" :nilai="$periode?->hari_pengingat ?? 14"/>
  </div>
  <p class="xs muted">Mengganti nama periode membuat periode baru dan menonaktifkan periode lama. Verifikasi yang disetujui setelahnya berlaku sampai batas periode aktif.</p>
</form>
<div class="grid-3">@foreach ($statistik as [$lab, $n, $ik, $cls])<div class="stat {{ $cls }}"><span class="stat__value">{{ $n }}</span><span class="stat__label"><x-ikon :n="$ik"/>{{ $lab }}</span></div>@endforeach</div>
<section class="panel panel--flush">
  <div class="panel__head" style="padding:16px 20px 0"><h2>Mahasiswa</h2>
    <form method="GET" class="row"><select class="field__input" name="filter" style="width:auto;min-height:36px" aria-label="Filter" data-autosubmit>
      @foreach (['semua' => 'Semua', 'segera' => "Berakhir ≤ {$hp} hari", 'kedaluwarsa' => 'Kedaluwarsa', 'pending' => 'Pending', 'ditolak' => 'Ditolak'] as $v => $t)<option value="{{ $v }}" @selected($filter === $v)>{{ $t }}</option>@endforeach</select>
      <noscript><button class="btn btn--secondary btn--sm" type="submit">Terapkan</button></noscript></form></div>
  <form method="POST" action="{{ route('admin.eligibilitas.cek') }}" class="row" style="padding:12px 20px 0" novalidate>
    @csrf
    <div class="field" style="flex-direction:row;align-items:center;gap:8px"><label class="field__label" for="f-tanggal">Tanggal pemeriksaan</label><input class="field__input" style="width:auto;min-height:36px" id="f-tanggal" name="tanggal" type="date" value="{{ old('tanggal', today()->toDateString()) }}" min="{{ today()->toDateString() }}"></div>
    <button class="btn btn--secondary btn--sm" type="submit"><x-ikon n="refresh-cw"/>Jalankan pemeriksaan kedaluwarsa</button>
    <x-galat nama="tanggal"/>
  </form>
  <p class="xs muted" style="padding:6px 20px 0">Pemeriksaan otomatis berjalan setiap hari lewat <code>php artisan schedule:work</code>. Memilih tanggal setelah hari ini mengubah data sungguhan; gunakan hanya untuk demonstrasi.</p>
  @if ($daftar->isEmpty())
    <x-kosong ikon="users" judul="Belum ada mahasiswa pada filter ini."/>
  @else
  <div class="table-wrap" style="margin-top:12px"><table class="table"><thead><tr><th>Nama</th><th>Perguruan tinggi</th><th>Berlaku sampai</th><th>Sisa</th><th>Status akun</th><th>Re-verifikasi</th><th></th></tr></thead><tbody>
    @foreach ($daftar as $m)
      @php $s = $sisa($m); @endphp
      <tr><td><div class="cell-title">{{ $m->user->name }}</div><div class="cell-sub">{{ $m->user->email }}</div></td><td>{{ $m->perguruanTinggi->nama }}</td>
        <td class="tnum">{{ Fmt::tanggal($m->berlaku_sampai, true) }}</td><td class="tnum">{{ $s !== null ? $s . ' hari' : '—' }}</td><td><x-badge :status="$m->user->status_akun"/></td>
        <td>@if (isset($rePending[$m->user_id]))<a class="btn btn--ghost btn--sm" href="{{ route('admin.verifikasi.show', $rePending[$m->user_id]) }}">Tinjau re-verifikasi</a>@else<span class="muted small">—</span>@endif</td>
        <td>@if ($m->user->status_akun === 'terverifikasi')<button class="btn btn--ghost btn--sm" type="button" style="color:var(--color-error-700)" data-open="modal-cabut" data-action="{{ route('admin.eligibilitas.cabut', $m) }}" data-teks="Cabut verifikasi {{ $m->user->name }}? Akses mencari dan melamar akan ditutup.">Cabut verifikasi</button>@endif</td></tr>
    @endforeach
  </tbody></table></div>@endif
</section>
<x-modal id="modal-cabut" judul="Cabut verifikasi?" nada="danger">
  <p data-teks-dinamis>Cabut verifikasi mahasiswa ini?</p>
  <form method="POST" id="form-cabut" data-dynamic-action class="form">@csrf
    <x-pilihan nama="alasan" label="Alasan" wajib kosong="Pilih alasan" :opsi="['Status tidak aktif atau lulus' => 'Status tidak aktif atau lulus', 'Lainnya' => 'Lainnya']" id="f-cabut-alasan"/>
    <x-teks nama="catatan" label="Catatan" maks="300" hint="Wajib bila alasan Lainnya." id="f-cabut-catatan" style="min-height:70px"/></form>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--danger" type="submit" form="form-cabut">Cabut verifikasi</button></x-slot:kaki>
</x-modal>
@endsection
