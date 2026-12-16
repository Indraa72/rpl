<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Akses ditolak · Laju Rental</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body><div class="halaman-galat"><div>
<div class="kode">403</div><h1>Akses ditolak</h1>
<p>{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
<a class="btn btn-utama" href="{{ url('/dashboard') }}">Kembali ke dashboard</a>
</div></div></body></html>
