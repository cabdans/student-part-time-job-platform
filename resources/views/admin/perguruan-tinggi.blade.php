@extends('layouts.panel')
@section('judul', 'Perguruan Tinggi')
@section('id-halaman', 'ADM-06')
@section('konten')
@php use App\Support\Kampus; @endphp
<div class="page__head"><div><h1>Perguruan Tinggi</h1><p class="muted">Daftar kampus dan domain email yang diterima saat registrasi Mahasiswa.</p></div></div>

<form method="POST" action="{{ $ubah ? route('admin.pt.update', $ubah) : route('admin.pt.store') }}" class="panel form" id="form-pt" novalidate>
  @csrf @if ($ubah) @method('PUT') @endif
  <div class="panel__head"><h2>{{ $ubah ? 'Ubah: ' . $ubah->nama : 'Tambah perguruan tinggi' }}</h2>
    <div class="row">@if ($ubah)<a class="btn btn--ghost btn--sm" href="{{ route('admin.pt.index') }}">Batal</a>@endif
      <button class="btn btn--primary btn--sm" type="submit"><x-ikon :n="$ubah ? 'save' : 'plus'"/>{{ $ubah ? 'Simpan perubahan' : 'Tambah' }}</button></div></div>
  <div class="grid-4">
    <div style="grid-column:span 2"><x-input nama="nama" label="Nama perguruan tinggi" wajib maxlength="150" :nilai="$ubah?->nama" placeholder="Universitas Widyatama"/></div>
    <x-input nama="singkatan" label="Singkatan" maxlength="30" :nilai="$ubah?->singkatan" placeholder="UTama"/>
    <x-pilihan nama="jenis" label="Jenis" wajib :opsi="['negeri' => 'Negeri (PTN)', 'swasta' => 'Swasta (PTS)']" :nilai="$ubah?->jenis ?? 'swasta'"/>
  </div>
  <x-input nama="domain_email" label="Domain email kampus" wajib maxlength="255" :nilai="$ubah?->domain_email" placeholder="widyatama.ac.id"
    hint="Tanpa @. Pisahkan dengan koma bila lebih dari satu. Subdomain otomatis diterima: ugm.ac.id juga menerima @mail.ugm.ac.id."/>
</form>

<section class="panel panel--flush">
  <div class="panel__head" style="padding:16px 20px 0"><h2>Daftar ({{ $daftar->count() }})</h2>
    <form method="GET" class="row">
      <input class="field__input" style="width:auto;min-height:36px" type="search" name="q" value="{{ $q }}" placeholder="Cari nama/domain" aria-label="Cari">
      <select class="field__input" name="jenis" style="width:auto;min-height:36px" aria-label="Jenis" data-autosubmit>
        @foreach (['semua' => 'Semua', 'negeri' => 'Negeri', 'swasta' => 'Swasta'] as $v => $t)<option value="{{ $v }}" @selected($jenis === $v)>{{ $t }}</option>@endforeach</select>
      <button class="btn btn--secondary btn--sm" type="submit">Cari</button></form></div>
  @if ($daftar->isEmpty())
    <x-kosong ikon="school" judul="Tidak ada perguruan tinggi yang cocok."/>
  @else
  <div class="table-wrap" style="margin-top:12px"><table class="table"><thead><tr><th>Perguruan tinggi</th><th>Jenis</th><th>Domain email</th><th class="tnum">Mahasiswa</th><th></th></tr></thead><tbody>
    @foreach ($daftar as $p)
      <tr><td><div class="cell-title">{{ $p->nama }}</div>@if($p->singkatan)<div class="cell-sub">{{ $p->singkatan }}</div>@endif</td>
        <td><span class="badge badge--{{ $p->jenis === 'negeri' ? 'info' : 'neutral' }}">{{ $p->jenis === 'negeri' ? 'Negeri' : 'Swasta' }}</span></td>
        <td class="small">@foreach ($p->daftarDomain() as $d)<code>{{ '@' . $d }}</code>@if(! $loop->last), @endif @endforeach</td>
        <td class="tnum">{{ $p->mahasiswa_count }}</td>
        <td style="white-space:nowrap"><a class="btn btn--ghost btn--sm" href="{{ route('admin.pt.index', ['ubah' => $p->id]) }}#form-pt">Ubah</a>
          @if ($p->mahasiswa_count === 0)<button class="btn btn--ghost btn--sm" type="button" style="color:var(--color-error-700)" data-open="modal-hapus-pt" data-action="{{ route('admin.pt.destroy', $p) }}" data-teks="Hapus {{ $p->nama }} dari daftar? Mahasiswa kampus ini tidak bisa mendaftar sampai ditambahkan lagi.">Hapus</button>@endif</td></tr>
    @endforeach
  </tbody></table></div>@endif
  <p class="xs muted" style="padding:10px 20px 16px">Data awal: 10 PTN dan 10 PTS teratas versi {{ Kampus::SUMBER }}, ditambah Universitas Widyatama. Domain diambil dari situs resmi tiap kampus; domain email mahasiswa yang spesifik perlu dicek ke kampus masing-masing.</p>
</section>

<x-modal id="modal-hapus-pt" judul="Hapus perguruan tinggi?" nada="danger">
  <p data-teks-dinamis>Hapus perguruan tinggi ini?</p>
  <form method="POST" id="form-hapus-pt" data-dynamic-action>@csrf @method('DELETE')</form>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--danger" type="submit" form="form-hapus-pt">Hapus</button></x-slot:kaki>
</x-modal>
@endsection
