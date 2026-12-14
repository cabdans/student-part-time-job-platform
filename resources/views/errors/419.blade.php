@extends('layouts.publik')
@section('judul', 'Sesi berakhir')
@section('kelas-halaman', 'page--narrow')
@section('konten')
<div class="panel"><x-kosong ikon="clock" judul="Sesi berakhir" teks="Halaman sudah terlalu lama dibuka. Muat ulang halaman lalu coba lagi." :ditolak="false">
  <a class="btn btn--primary" href="{{ auth()->check() ? auth()->user()->beranda() : route('beranda') }}">Kembali ke beranda</a></x-kosong></div>
@endsection
