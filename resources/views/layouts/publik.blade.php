@extends('layouts.base')
@section('kerangka')
<header class="navbar"><div class="navbar__inner">@include('partials.brand')
  <div class="navbar__right">
    @auth
      <a class="btn btn--ghost btn--sm" href="{{ auth()->user()->beranda() }}">Ke aplikasi</a>
      <form method="POST" action="{{ route('keluar') }}" class="inline-form">@csrf<button class="btn btn--ghost btn--sm" type="submit"><x-ikon n="log-out"/>Keluar</button></form>
    @else
      <a class="btn btn--ghost btn--sm" href="{{ route('masuk') }}">Masuk</a>
      <a class="btn btn--primary btn--sm" href="{{ route('daftar.mahasiswa') }}">Daftar</a>
    @endauth
  </div></div></header>
<main id="main" class="page @yield('kelas-halaman')">
  @include('partials.flash')
  @yield('konten')
</main>
@yield('setelah-main')
@endsection
