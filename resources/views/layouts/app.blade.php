<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('judul')@yield('judul') — {{ $situs->nama_singkat }}@else{{ $situs->nama_situs }}@endif</title>
    <meta name="description" content="{{ $situs->deskripsi_meta }}">
    <link rel="icon" href="{{ $situs->logo ? berkas($situs->logo) : asset('img/lambang.svg') }}">
    @foreach (['vendor/bootstrap/bootstrap.min.css', 'vendor/fontawesome/css/all.min.css', 'vendor/aos/aos.css', 'vendor/swiper/swiper-bundle.min.css', 'css/situs.css'] as $css)
        <link rel="stylesheet" href="{{ asset($css) }}">
    @endforeach
    <noscript><style>[data-aos]{opacity:1!important;transform:none!important}</style></noscript>
</head>
<body>
    <a class="lewati" href="#konten">Lewati ke konten</a>
    @include('partials.navbar')
    <main id="konten">@yield('konten')</main>
    @include('partials.footer')
    @foreach (['vendor/bootstrap/bootstrap.bundle.min.js', 'vendor/aos/aos.js', 'vendor/swiper/swiper-bundle.min.js', 'js/situs.js'] as $js)
        <script src="{{ asset($js) }}"></script>
    @endforeach
</body>
</html>
