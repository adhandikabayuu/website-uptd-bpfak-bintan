<section class="judul-halaman">
    <div class="container">
        <nav aria-label="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a> <span>/</span> {{ $induk ?? $judul }}</nav>
        <h1>{{ $judul }}</h1>
        @isset($sub)<p>{{ $sub }}</p>@endisset
    </div>
</section>
