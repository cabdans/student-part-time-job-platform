@extends('layouts.publik')
@section('judul', 'Terjadi kesalahan')
@section('kelas-halaman', 'page--narrow')
@section('konten')
<div class="panel"><x-kosong ikon="circle-alert" judul="Terjadi kesalahan" teks="Sistem sedang bermasalah. Coba lagi beberapa saat lagi." :ditolak="false">
  <a class="btn btn--primary" href="{{ auth()->check() ? auth()->user()->beranda() : route('beranda') }}">Kembali ke beranda</a></x-kosong></div>
@endsection
