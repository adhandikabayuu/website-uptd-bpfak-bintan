@php
    $menu = [
        ['Beranda', 'beranda'],
        ['Profil', 'profil.*', [
            ['Sejarah dan Profil Instansi', route('profil.sejarah')],
            ['Nilai-Nilai Organisasi', route('profil.nilai')],
            ['Visi, Misi dan Motto', route('profil.visi')],
        ]],
        ['Organisasi', 'organisasi.*', [
            ['Struktur Organisasi', route('organisasi.struktur')],
            ['Pembagian Tugas', route('organisasi.tugas')],
        ]],
        ['Operasional', 'operasional*', array_merge(
            [['Diagram Alur', route('operasional')]],
            collect(\App\Models\AlurOperasional::KATEGORI)->map(fn ($l, $k) => [$l, route('operasional.kategori', $k)])->values()->all()
        )],
        ['Publikasi', ['berita.*', 'pengumuman.*', 'dokumen', 'galeri'], [
            ['Berita', route('berita.index')],
            ['Pengumuman', route('pengumuman.index')],
            ['Dokumen', route('dokumen')],
            ['Galeri dan Video', route('galeri')],
        ]],
        ['Kontak Kami', 'kontak'],
    ];
@endphp
<header class="kepala" id="kepala">
    <div class="topbar d-none d-lg-block">
        <div class="container d-flex justify-content-between">
            <span><i class="fa-regular fa-clock me-1"></i> Senin–Kamis {{ $kontak->jam_senin_kamis }} · Jumat {{ $kontak->jam_jumat }}</span>
            @if ($kontak->email)<a href="mailto:{{ $kontak->email }}"><i class="fa-regular fa-envelope me-1"></i> {{ $kontak->email }}</a>@endif
        </div>
    </div>
    <nav class="navbar navbar-expand-xl navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">
                <img src="{{ $situs->logo ? berkas($situs->logo) : asset('img/lambang.svg') }}" alt="" width="46" height="46">
                <span><strong>{{ $situs->nama_singkat }}</strong><small>Balai Pengelolaan Farmasi dan Alat Kesehatan</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    @foreach ($menu as $m)
                        @php($aktif = request()->routeIs(...(array) $m[1]))
                        @if (isset($m[2]))
                            <li class="nav-item dropdown">
                                <button class="nav-link dropdown-toggle {{ $aktif ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">{{ $m[0] }}</button>
                                <ul class="dropdown-menu">
                                    @foreach ($m[2] as [$label, $url])
                                        <li><a class="dropdown-item {{ url()->current() === $url ? 'active' : '' }}" href="{{ $url }}">{{ $label }}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link {{ $aktif ? 'active' : '' }}" href="{{ route($m[1]) }}">{{ $m[0] }}</a></li>
                        @endif
                    @endforeach
                </ul>
                <form class="cari-nav" action="{{ route('cari') }}" role="search">
                    <input type="search" name="q" class="form-control" placeholder="Cari…" aria-label="Cari informasi" minlength="2" maxlength="100" required>
                    <button aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>
        </div>
    </nav>
</header>
