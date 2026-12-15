<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('judul') — Admin</title>
    @foreach (['vendor/bootstrap/bootstrap.min.css', 'vendor/fontawesome/css/all.min.css', 'vendor/ckeditor/ckeditor5.css', 'css/admin.css'] as $css)
        <link rel="stylesheet" href="{{ asset($css) }}">
    @endforeach
</head>
<body>
@php
    $menu = [
        'Instansi' => [['profil.edit', 'Profil Instansi', 'fa-building'], ['riwayat.index', 'Riwayat Sejarah', 'fa-clock-rotate-left'], ['nilai.index', 'Nilai Organisasi', 'fa-star'], ['visi-misi.index', 'Visi, Misi, Motto', 'fa-bullseye']],
        'Organisasi' => [['jabatan.index', 'Struktur Organisasi', 'fa-sitemap'], ['pegawai.index', 'Data Pegawai', 'fa-users'], ['tugas.index', 'Pembagian Tugas', 'fa-list-check'], ['alur.index', 'Alur Operasional', 'fa-diagram-project']],
        'Publikasi' => [['berita.index', 'Berita', 'fa-newspaper'], ['pengumuman.index', 'Pengumuman', 'fa-bullhorn'], ['dokumen.index', 'Dokumen PDF', 'fa-file-pdf'], ['galeri.index', 'Galeri Foto', 'fa-images'], ['video.index', 'Video', 'fa-video']],
        'Situs' => [['kontak.edit', 'Informasi Kontak', 'fa-address-book'], ['pengaturan.edit', 'Pengaturan Website', 'fa-gear'], ['akun', 'Akun Saya', 'fa-user-lock']],
    ];
@endphp
<div class="d-lg-flex">
    <aside class="samping offcanvas-lg offcanvas-start" tabindex="-1" id="samping">
        <div class="merek"><img src="{{ asset('img/lambang.svg') }}" width="36" height="36" alt=""> <span>Admin BPFAK</span>
            <button type="button" class="btn-close btn-close-white d-lg-none ms-auto" data-bs-dismiss="offcanvas" data-bs-target="#samping" aria-label="Tutup"></button></div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            @foreach ($menu as $grup => $daftar)
                <h2>{{ $grup }}</h2>
                @foreach ($daftar as [$r, $label, $ikon])
                    <a href="{{ route('admin.'.$r) }}" class="{{ request()->routeIs('admin.'.explode('.', $r)[0].'*') ? 'aktif' : '' }}"><i class="fa-solid {{ $ikon }}"></i> {{ $label }}</a>
                @endforeach
            @endforeach
        </nav>
    </aside>
    <div class="flex-grow-1 min-w-0">
        <header class="atas">
            <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#samping" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
            <h1>@yield('judul')</h1>
            <a class="btn btn-sm btn-outline-primary ms-auto" href="{{ route('beranda') }}" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i><span class="d-none d-sm-inline"> Lihat situs</span></a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-right-from-bracket"></i><span class="d-none d-sm-inline"> Keluar</span></button></form>
        </header>
        <main class="p-3 p-lg-4">
            @include('admin.pesan')
            @yield('konten')
        </main>
    </div>
</div>
@foreach (['vendor/bootstrap/bootstrap.bundle.min.js', 'vendor/ckeditor/ckeditor5.umd.js', 'js/admin.js'] as $js)
    <script src="{{ asset($js) }}"></script>
@endforeach
</body>
</html>
