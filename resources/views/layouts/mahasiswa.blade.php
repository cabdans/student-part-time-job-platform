@extends('layouts.base')
@section('kerangka')
@php
  $u = auth()->user();
  $terbatas = in_array($u->status_akun, ['kedaluwarsa', 'ditolak']);
  $menu = [
    ['mahasiswa.lowongan.*', route('mahasiswa.lowongan.index'), 'search', 'Cari Lowongan', ! $terbatas],
    ['mahasiswa.lamaran.index', route('mahasiswa.lamaran.index'), 'send', 'Lamaran Saya', true],
    ['mahasiswa.profil.*', route('mahasiswa.profil.edit'), 'calendar-days', 'Profil & Availability', true],
    ['mahasiswa.status.*', route('mahasiswa.status.show'), 'shield-check', 'Status Akses', true],
  ];
@endphp
<header class="navbar"><div class="navbar__inner">@include('partials.brand')
  <nav class="navbar__menu" aria-label="Menu Mahasiswa">
    @foreach ($menu as [$pola, $url, $ikon, $label, $tampil])
      @if ($tampil)
        <a class="navbar__link {{ request()->routeIs($pola) ? 'navbar__link--active' : '' }}" href="{{ $url }}" @if(request()->routeIs($pola)) aria-current="page" @endif><x-ikon :n="$ikon"/>{{ $label }}</a>
      @endif
    @endforeach
    <form method="POST" action="{{ route('keluar') }}" class="inline-form hide-desktop">@csrf<button class="navbar__link link-btn" style="text-decoration:none" type="submit"><x-ikon n="log-out"/>Keluar</button></form>
  </nav>
  <div class="navbar__right">
    <div class="user-chip"><span class="avatar" aria-hidden="true">{{ $u->inisial() }}</span><div class="user-chip__meta">{{ $u->name }}<span><x-badge :status="$u->status_akun"/></span></div></div>
    <form method="POST" action="{{ route('keluar') }}" class="inline-form hide-mobile">@csrf<button class="btn btn--ghost btn--icon" type="submit" aria-label="Keluar" title="Keluar"><x-ikon n="log-out"/></button></form>
    <button class="btn btn--ghost btn--icon navbar__toggle" type="button" aria-label="Buka menu" aria-expanded="false"><x-ikon n="menu"/></button>
  </div></div></header>
<main id="main" class="page @yield('kelas-halaman')">
  @include('partials.flash')
  @yield('konten')
</main>
@yield('setelah-main')
@endsection
