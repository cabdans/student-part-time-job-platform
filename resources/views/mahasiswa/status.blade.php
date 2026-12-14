@extends('layouts.mahasiswa')
@section('judul', 'Status Akses')
@section('id-halaman', 'MHS-09')
@section('konten')
@php
  use App\Support\Fmt;
  $s = $user->status_akun;
  $kartu = [
    'terverifikasi' => ['success', 'badge-check', 'Status mahasiswa terverifikasi', $sisaHari !== null && $sisaHari <= $hariPengingat
        ? "Masa verifikasi berakhir dalam {$sisaHari} hari (" . Fmt::tanggal($m->berlaku_sampai) . '). Unggah bukti aktif semester berikutnya agar akses melamar tidak terputus.'
        : 'Status mahasiswa terverifikasi sampai ' . Fmt::tanggal($m->berlaku_sampai) . ". Formulir verifikasi ulang terbuka {$hariPengingat} hari sebelum tanggal tersebut."],
    'pending' => ['warning', 'clock', 'Akun Anda menunggu verifikasi Admin', 'Anda sudah dapat mencari lowongan. Tombol melamar aktif setelah Admin menyetujui data Anda.'],
    'ditolak' => ['error', 'circle-x', 'Verifikasi ditolak', 'Alasan: ' . ($ditolak?->alasan_penolakan ?? '—') . ($ditolak?->catatan ? ' — ' . $ditolak->catatan : '') . '. Perbaiki data lalu ajukan ulang.'],
    'kedaluwarsa' => ['neutral', 'calendar-x', 'Masa verifikasi berakhir', 'Masa verifikasi status mahasiswa Anda berakhir pada ' . Fmt::tanggal($m->berlaku_sampai) . '. Unggah bukti aktif semester terbaru untuk memulihkan akses mencari dan melamar lowongan.'],
  ][$s];
@endphp
<div class="page__head"><div><h1>Status Akses</h1><p class="muted">Verifikasi status mahasiswa berlaku per semester{{ $periode ? ' (' . $periode->nama . ')' : '' }}.</p></div></div>
<section class="panel" aria-live="polite">
  <div class="status-hero"><div class="status-hero__icon tone-{{ $kartu[0] }}"><x-ikon :n="$kartu[1]"/></div>
    <div class="stack" style="gap:6px"><div class="row"><x-badge :status="$s"/></div><h2>{{ $kartu[2] }}</h2><p class="muted">{{ $kartu[3] }}</p>
      @if ($s === 'kedaluwarsa')<ul class="small muted" style="margin:4px 0 0;padding-left:18px"><li>Mencari dan melihat lowongan: ditutup</li><li>Melamar: ditutup</li><li>Lamaran Saya dan Profil & Availability: tetap dapat dibuka</li></ul>@endif
      @if ($rePending)<x-alert tipe="info">Bukti aktif terkirim pada {{ Fmt::tanggal($rePending->diajukan_pada) }} dan menunggu tinjauan Admin. Akses dipulihkan setelah disetujui.</x-alert>@endif
      <div class="row">@if ($s === 'ditolak')<a class="btn btn--primary" href="{{ route('mahasiswa.verifikasi.create') }}">Ajukan ulang</a>@else<a class="btn btn--secondary" href="{{ route('mahasiswa.profil.edit') }}"><x-ikon n="calendar-days"/>Perbarui availability</a>@endif</div>
    </div></div>
</section>
@if ($bolehReverif)
<section class="panel" aria-labelledby="rv-t">
  <div><h2 id="rv-t">Verifikasi ulang semester</h2><p class="small muted">Unggah bukti aktif untuk semester berjalan. Admin meninjau sebelum akses diperpanjang.</p></div>
  <form method="POST" action="{{ route('mahasiswa.status.reverifikasi') }}" enctype="multipart/form-data" class="form" novalidate>
    @csrf
    <div class="grid-2">
      <x-input nama="semester" label="Semester saat ini" type="number" wajib :min="$m->semester ?? 1" max="14" :nilai="$m->semester"/>
      <x-pilihan nama="jenis_bukti_aktif" label="Jenis bukti aktif" wajib kosong="Pilih jenis bukti" :opsi="\App\Support\Status::BUKTI_AKTIF"/>
    </div>
    <x-unggah nama="bukti_aktif" label="File bukti aktif"/>
    <div class="field {{ $errors->has('keaslian') ? 'is-error' : '' }}"><label class="check"><input type="checkbox" name="keaslian" value="1" required> <span>Saya menyatakan data dan dokumen yang diunggah benar dan milik saya sendiri.</span></label><x-galat nama="keaslian"/></div>
    <div class="row" style="justify-content:flex-end"><button class="btn btn--primary" type="submit"><x-ikon n="send"/>Kirim re-verifikasi</button></div>
  </form>
</section>
@endif
<section class="panel panel--flush" aria-labelledby="hist-t"><div style="padding:16px 20px 0"><h2 id="hist-t">Riwayat verifikasi</h2></div>
  @if ($riwayat->isEmpty())<p class="muted small" style="padding:16px 20px">Belum ada riwayat verifikasi.</p>@else
  <div class="table-wrap"><table class="table table--stack"><thead><tr><th>Periode</th><th>Jenis</th><th>Diajukan</th><th>Status</th><th>Keterangan</th></tr></thead><tbody>
    @foreach ($riwayat as $v)
      <tr><td>{{ $v->periode?->nama ?? '—' }}</td><td>{{ $v->jenis === 'awal' ? 'Awal' : 'Re-verifikasi' }}</td><td class="tnum">{{ Fmt::tanggal($v->diajukan_pada, true) }}</td><td><x-badge :status="$v->status"/></td>
        <td class="small">@if($v->status === 'ditolak'){{ $v->alasan_penolakan }}{{ $v->catatan ? ' — ' . $v->catatan : '' }}@elseif($v->status === 'disetujui')Disetujui {{ Fmt::tanggal($v->diputuskan_pada, true) }}@else Menunggu tinjauan Admin @endif</td></tr>
    @endforeach
  </tbody></table></div>@endif
</section>
<p class="small muted">Ingin menghapus akun dan data Anda? Hubungi Admin platform (hak subjek data, UU No. 27 Tahun 2022).</p>
@endsection
