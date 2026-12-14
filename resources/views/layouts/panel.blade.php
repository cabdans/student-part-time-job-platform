@extends('layouts.base')
@section('kerangka')
@php
  $u = auth()->user();
  if ($u->isEmployer()) {
    $label = 'Employer'; $sub = $u->employer?->nama() ?? '';
    $menu = [
      ['employer.dashboard', route('employer.dashboard'), 'layout-dashboard', 'Dashboard'],
      ['employer.lowongan.index', route('employer.lowongan.index'), 'list', 'Lowongan Saya'],
      ['employer.lowongan.create', route('employer.lowongan.create'), 'plus', 'Buat Lowongan'],
      ['employer.pelamar.*', route('employer.pelamar.pintasan'), 'users', 'Kelola Pelamar'],
      ['employer.verifikasi.*', route('employer.verifikasi.show'), 'shield-check', 'Verifikasi Akun'],
    ];
  } else {
    $label = 'Admin'; $sub = 'Admin platform';
    $menu = [
      ['admin.dashboard', route('admin.dashboard'), 'layout-dashboard', 'Dashboard'],
      ['admin.verifikasi.*', route('admin.verifikasi.index'), 'badge-check', 'Verifikasi Akun'],
      ['admin.moderasi.*', route('admin.moderasi.index'), 'clipboard-check', 'Moderasi Lowongan'],
      ['admin.eligibilitas.*', route('admin.eligibilitas.index'), 'calendar-clock', 'Monitoring Eligibilitas'],
      ['admin.pt.*', route('admin.pt.index'), 'school', 'Perguruan Tinggi'],
    ];
  }
  $aktif = trim($__env->yieldContent('menu-aktif'));
@endphp
<div class="shell">
<aside class="sidebar" aria-label="Menu {{ $label }}">@include('partials.brand')<span class="sidebar__label">{{ $label }}</span>
  @foreach ($menu as [$pola, $url, $ikon, $teks])
    @php $on = $aktif ? $aktif === $pola : request()->routeIs($pola); @endphp
    <a class="sidebar__link {{ $on ? 'sidebar__link--active' : '' }}" href="{{ $url }}" @if($on) aria-current="page" @endif><x-ikon :n="$ikon"/>{{ $teks }}</a>
  @endforeach
  <div class="sidebar__foot">
    <div class="user-chip"><span class="avatar" aria-hidden="true">{{ $u->inisial() }}</span><div class="user-chip__meta">{{ $u->name }}<span>{{ $sub }}</span></div></div>
    @if ($u->isEmployer())<span><x-badge :status="$u->status_akun"/></span>@endif
    <form method="POST" action="{{ route('keluar') }}" class="inline-form">@csrf<button class="sidebar__link link-btn" style="text-decoration:none;width:100%" type="submit"><x-ikon n="log-out"/>Keluar</button></form>
  </div>
</aside>
<div class="shell__main">
  <header class="topbar"><button class="btn btn--ghost btn--icon topbar__toggle" type="button" aria-label="Buka menu"><x-ikon n="menu"/></button>@include('partials.brand')</header>
  <main id="main" class="page @yield('kelas-halaman')">
    @include('partials.flash')
    @yield('konten')
  </main>
</div></div>
@yield('setelah-main')
@endsection
