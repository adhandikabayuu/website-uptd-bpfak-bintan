<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Login Admin — {{ $situs->nama_singkat }}</title>
    @foreach (['vendor/bootstrap/bootstrap.min.css', 'vendor/fontawesome/css/all.min.css', 'css/admin.css'] as $css)<link rel="stylesheet" href="{{ asset($css) }}">@endforeach
</head>
<body class="login">
    <form method="post" action="{{ route('login') }}" class="card card-body shadow">
        @csrf
        <div class="text-center mb-3"><img src="{{ $situs->logo ? berkas($situs->logo) : asset('img/lambang.svg') }}" width="64" height="64" alt=""><h1 class="h5 mt-2 mb-0">Login Admin</h1><small class="text-muted">{{ $situs->nama_singkat }}</small></div>
        @include('admin.pesan')
        <label class="form-label" for="email">Email</label>
        <input type="email" class="form-control mb-3" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        <label class="form-label" for="password">Kata sandi</label>
        <input type="password" class="form-control mb-3" id="password" name="password" required autocomplete="current-password">
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1"><label class="form-check-label" for="ingat">Ingat saya</label></div>
        <button class="btn btn-primary w-100">Masuk</button>
        <a class="d-block text-center small mt-3" href="{{ route('beranda') }}">← Kembali ke website</a>
    </form>
</body>
</html>
