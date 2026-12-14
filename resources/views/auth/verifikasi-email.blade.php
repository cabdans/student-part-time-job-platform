@extends('layouts.publik')
@section('judul', 'Verifikasi Email')
@section('id-halaman', 'MHS-02')
@section('kelas-halaman', 'page--narrow')
@section('konten')
<div class="panel">
  <x-stepper :langkah="$user->isMahasiswa() ? ['Akun', 'Verifikasi email', 'Data & dokumen', 'Tinjauan Admin'] : ['Akun', 'Verifikasi email', 'Dokumen', 'Tinjauan Admin']" :aktif="1"/>
  <div class="stack" style="gap:6px;text-align:center;justify-items:center"><span class="empty-state__icon"><x-ikon n="inbox"/></span><h1>Cek email {{ $user->isMahasiswa() ? 'kampus ' : '' }}Anda</h1>
    <p class="muted">Kode verifikasi telah dikirim ke <strong>{{ \App\Support\Fmt::emailSamar($user->email) }}</strong>. Kode berlaku 10 menit.</p></div>
  @if ($kodeLokal)
    <div class="dev-note">Mode lokal: email belum dikirim sungguhan karena <code>MAIL_MAILER=log</code> (lihat README bagian Email). Kode Anda: <code>{{ $kodeLokal }}</code></div>
  @endif
  <form method="POST" action="{{ route('verifikasi-email.verify') }}" class="stack" style="justify-items:center" data-otp-form novalidate>
    @csrf
    <input type="hidden" name="kode" value="">
    <div class="field {{ $errors->has('kode') ? 'is-error' : '' }}" style="align-items:center"><span class="field__label sr-only">Kode verifikasi</span>
      <div class="otp">@for ($i = 0; $i < 6; $i++)<input inputmode="numeric" maxlength="1" autocomplete="one-time-code" aria-label="Digit {{ $i + 1 }}" @disabled($terkunci)>@endfor</div>
      <x-galat nama="kode"/></div>
    <button class="btn btn--primary" type="submit" data-otp-submit style="min-width:220px" @disabled($terkunci)>Verifikasi</button>
  </form>
  <div class="row" style="justify-content:center">
    <form method="POST" action="{{ route('verifikasi-email.resend') }}" class="inline-form">@csrf<button class="btn btn--ghost btn--sm" type="submit" data-countdown="{{ $sisaDetik }}">Kirim ulang kode</button></form>
    <form method="POST" action="{{ route('keluar') }}" class="inline-form">@csrf<button class="btn btn--ghost btn--sm" type="submit">Ubah email</button></form>
  </div>
</div>
@endsection
