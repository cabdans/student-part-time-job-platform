@extends('layouts.publik')
@section('judul', 'Halaman tidak ditemukan')
@section('kelas-halaman', 'page--narrow')
@section('konten')
<div class="panel"><x-kosong ikon="search-x" judul="Halaman tidak ditemukan" :teks="$exception->getMessage() ?: 'Halaman yang Anda cari tidak ada atau sudah dipindahkan.'" :ditolak="false">
  <a class="btn btn--primary" href="{{ auth()->check() ? auth()->user()->beranda() : route('beranda') }}">Kembali ke beranda</a></x-kosong></div>
@endsection
