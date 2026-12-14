@extends('layouts.panel')
@section('judul', 'Lowongan Saya')
@section('id-halaman', 'EMP-05')
@section('konten')
@php use App\Support\Fmt; $hitung = $lowongan->countBy('status'); @endphp
<div class="page__head"><div><h1>Lowongan Saya</h1><p class="muted">Lowongan tampil kepada mahasiswa setelah lolos moderasi Admin.</p></div>@if (auth()->user()->status_akun !== 'ditolak')<a class="btn btn--primary" href="{{ route('employer.lowongan.create') }}"><x-ikon n="plus"/>Buat Lowongan</a>@endif</div>
<div class="panel panel--flush">
  <div style="padding:0 16px"><div class="tabs" role="tablist" data-tabs="#tabel-lowongan" data-empty="#lw-kosong">
    @foreach (['semua' => 'Semua', 'draft' => 'Draft', 'menunggu_moderasi' => 'Menunggu moderasi', 'publik' => 'Publik', 'ditolak' => 'Ditolak', 'ditutup' => 'Ditutup'] as $v => $t)
      <button type="button" class="tab" role="tab" data-filter="{{ $v }}" data-label="{{ $t }}" aria-selected="{{ $v === $tab ? 'true' : 'false' }}">{{ $t }} <span class="tab__count">{{ $v === 'semua' ? $lowongan->count() : ($hitung[$v] ?? 0) }}</span></button>
    @endforeach</div></div>
  <div class="table-wrap" id="tabel-lowongan"><table class="table"><thead><tr><th>Posisi</th><th>Status</th><th>Pelamar</th><th>Batas</th><th>Diperbarui</th><th><span class="sr-only">Aksi</span></th></tr></thead><tbody>
    @foreach ($lowongan as $l)
      <tr data-row-status="{{ $l->status }}" data-row-id="{{ $l->id }}"><td><div class="cell-title">{{ $l->judul() }}</div><div class="cell-sub">#{{ $l->id }} · {{ $l->jenisLabel() }} · {{ $l->sistemLabel() }}</div></td>
        <td><x-badge :status="$l->status"/></td><td class="tnum">{{ $l->lamaran_count }}</td><td class="tnum">{{ Fmt::tanggal($l->batas_lamaran, true) }}</td><td class="tnum">{{ Fmt::tanggal($l->updated_at, true) }}</td>
        <td><div class="row" style="gap:4px">
          @if ($l->status !== 'ditutup')<a class="btn btn--ghost btn--sm" href="{{ route('employer.lowongan.edit', $l) }}"><x-ikon n="pencil"/>Ubah</a>@endif
          @if (in_array($l->status, ['publik', 'ditutup']))<a class="btn btn--ghost btn--sm" href="{{ route('employer.pelamar.index', $l) }}"><x-ikon n="users"/>Pelamar</a>@endif
          @if ($l->status === 'publik')<button class="btn btn--ghost btn--sm" type="button" data-open="modal-tutup" data-action="{{ route('employer.lowongan.tutup', $l) }}"><x-ikon n="lock"/>Tutup</button>@endif
          @if ($l->status === 'draft')<button class="btn btn--ghost btn--sm" type="button" style="color:var(--color-error-700)" data-open="modal-hapus" data-action="{{ route('employer.lowongan.destroy', $l) }}"><x-ikon n="trash-2"/>Hapus</button>@endif
        </div></td></tr>
      @if ($l->status === 'ditolak' && $l->alasan_penolakan)
        <tr class="table__sub" data-row-sub="{{ $l->id }}"><td colspan="6"><x-ikon n="circle-alert"/> Ditolak Admin: {{ $l->alasan_penolakan }}. Perbaiki lalu publikasikan ulang.</td></tr>
      @endif
    @endforeach
  </tbody></table></div>
  <div id="lw-kosong" hidden><x-kosong ikon="list" judul="Tidak ada lowongan pada kategori ini."/></div>
</div>
<x-modal id="modal-tutup" judul="Tutup lowongan?" nada="danger">
  <p>Tutup lowongan ini? Lowongan tidak lagi tampil dan lamaran baru tidak dapat diterima.</p>
  <form method="POST" id="form-tutup" data-dynamic-action>@csrf</form>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--danger" type="submit" form="form-tutup">Tutup lowongan</button></x-slot:kaki>
</x-modal>
<x-modal id="modal-hapus" judul="Hapus draft?" nada="danger">
  <p>Hapus draft ini? Tindakan ini tidak dapat dibatalkan.</p>
  <form method="POST" id="form-hapus" data-dynamic-action>@csrf @method('DELETE')</form>
  <x-slot:kaki><button class="btn btn--ghost" type="button" data-close>Batal</button><button class="btn btn--danger" type="submit" form="form-hapus">Hapus</button></x-slot:kaki>
</x-modal>
@endsection
