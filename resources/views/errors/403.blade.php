@extends('layouts.publik')
@section('judul', 'Akses ditolak')
@section('kelas-halaman', 'page--narrow')
@section('konten')
<div class="panel"><x-kosong ikon="lock" judul="Akses ditolak" :teks="$exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.'" :ditolak="true">
  <a class="btn btn--primary" href="{{ auth()->check() ? auth()->user()->beranda() : route('beranda') }}">Kembali ke beranda</a></x-kosong></div>
@endsection
