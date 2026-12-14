<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('judul') · Student Part-Time Job Platform</title>
<link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
<script src="{{ asset('js/lucide.min.js') }}" defer></script>
<script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body data-page="@yield('id-halaman')">
<a class="skip-link" href="#main">Langsung ke konten</a>
@yield('kerangka')
</body>
</html>
