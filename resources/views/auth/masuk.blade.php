@extends('layouts.publik')
@section('judul', 'Masuk')
@section('id-halaman', 'UMM-02')
@section('kelas-halaman', 'page--narrow')
@section('konten')
<div class="panel">
  <div class="stack" style="gap:4px"><h1>Masuk</h1><p class="muted small">Masuk sebagai Mahasiswa, Employer, atau Admin.</p></div>
  <form method="POST" action="{{ route('masuk.store') }}" class="form" novalidate>
    @csrf
    <x-input nama="email" label="Email" type="email" wajib autocomplete="username" placeholder="nama@kampus.ac.id"/>
    <x-input nama="password" label="Kata sandi" type="password" wajib autocomplete="current-password" minlength="8"/>
    <label class="check"><input type="checkbox" name="ingat" value="1"> <span>Ingat saya</span></label>
    <button class="btn btn--primary btn--block" type="submit">Masuk</button>
  </form>
  <p class="small">Belum punya akun? <a href="{{ route('daftar.mahasiswa') }}">Daftar sebagai Mahasiswa</a> atau <a href="{{ route('daftar.employer') }}">Employer</a></p>
  @if ($akunDemo->isNotEmpty())
    <hr class="divider">
    <div class="stack"><span class="eyebrow">Masuk cepat (mode lokal)</span>
      <p class="xs muted">Hanya tampil saat <code>APP_ENV=local</code>. Kata sandi semua akun demo: <strong>password123</strong>.</p>
      <div class="demo-accounts">
        @foreach ($akunDemo as $a)
          <form method="POST" action="{{ route('masuk.demo') }}">@csrf<input type="hidden" name="email" value="{{ $a->email }}">
            <button class="btn btn--secondary btn--sm" type="submit"><span>{{ $a->name }} · {{ ucfirst($a->peran) }}</span><x-badge :status="$a->status_akun"/></button></form>
        @endforeach
      </div>
    </div>
  @endif
</div>
@endsection
