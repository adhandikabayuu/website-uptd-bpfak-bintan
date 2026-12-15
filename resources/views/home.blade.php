@extends('layouts.app')
@section('konten')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-up">
                <p class="eyebrow">Dinas Kesehatan Kabupaten Bintan</p>
                <h1>{{ $situs->nama_situs }}</h1>
                <p class="sub">{{ $situs->subjudul }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-emas" href="{{ route('profil.sejarah') }}">Kenali Kami</a>
                    <a class="btn btn-outline-light" href="{{ route('operasional') }}">Lihat Alur Operasional</a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <figure class="gambar-hero">
                    @if ($situs->gambar_hero)
                        <img src="{{ berkas($situs->gambar_hero) }}" alt="Kegiatan {{ $situs->nama_singkat }}">
                    @else
                        <img src="{{ asset('img/hero.png') }}"
     alt="Gudang Farmasi UPTD">
                        <figcaption>Ilustrasi</figcaption>
                    @endif
                </figure>
            </div>
        </div>
    </div>
</section>

<section class="bagian">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-7" data-aos="fade-up">
                <h2 class="judul">Profil Singkat</h2>
                <div class="teks-kaya lead-kecil">{!! $profil->tentang !!}</div>
                <a class="tautan" href="{{ route('profil.sejarah') }}">Baca sejarah instansi <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-3">
                    <div class="col-6"><div class="fakta"><i class="fa-solid fa-pills"></i>Sediaan Farmasi</div></div>
                    <div class="col-6"><div class="fakta"><i class="fa-solid fa-syringe"></i>Vaksin</div></div>
                    <div class="col-6"><div class="fakta"><i class="fa-solid fa-stethoscope"></i>Alat Kesehatan</div></div>
                    <div class="col-6"><div class="fakta"><i class="fa-solid fa-kit-medical"></i>Perbekalan Kesehatan</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bagian muda">
    <div class="container">
        <div class="kepala-bagian"><h2 class="judul">Visi dan Misi</h2></div>
        @include('partials.visi-misi')
    </div>
</section>

<section class="bagian">
    <div class="container">
        <div class="kepala-bagian"><h2 class="judul">Nilai Organisasi BERSERI</h2><p>Tujuh nilai yang menjadi pegangan dalam melayani.</p></div>
        @include('partials.kartu-nilai')
    </div>
</section>

<section class="bagian muda">
    <div class="container">
        <div class="kepala-bagian"><h2 class="judul">Struktur Organisasi</h2><p>{{ $profil->tipe_kelembagaan ? 'Kelembagaan '.$profil->tipe_kelembagaan : '' }}</p></div>
        <div class="row g-3 justify-content-center">
            @foreach ($jabatan as $j)
                <div class="col-sm-6 col-lg-4">@include('partials.kartu-jabatan', ['j' => $j])</div>
            @endforeach
        </div>
        <div class="text-center mt-4"><a class="btn btn-navy" href="{{ route('organisasi.struktur') }}">Lihat Struktur Organisasi</a></div>
    </div>
</section>

<section class="bagian gelap">
    <div class="container">
        <div class="kepala-bagian"><h2 class="judul">Alur Operasional</h2><p>Rancangan awal, belum merupakan SOP resmi.</p></div>
        <ol class="alur-ringkas">
            @foreach ($alur as $a)
                <li data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <a href="{{ route('operasional') }}#tahap-{{ $a->id }}"><i class="fa-solid {{ $a->ikon }}"></i><span>{{ $a->judul }}</span></a>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section class="bagian">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-end mb-4"><h2 class="judul mb-0">Berita Terbaru</h2><a class="tautan" href="{{ route('berita.index') }}">Semua berita</a></div>
                @if ($berita->isEmpty())
                    @include('partials.kosong', ['pesan' => 'Belum ada berita yang diterbitkan.', 'ikon' => 'fa-newspaper'])
                @else
                    <div class="swiper swiper-berita">
                        <div class="swiper-wrapper">
                            @foreach ($berita as $b)<div class="swiper-slide">@include('partials.kartu-berita')</div>@endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                @endif
            </div>
            <div class="col-lg-4">
                <div class="d-flex justify-content-between align-items-end mb-4"><h2 class="judul mb-0">Pengumuman</h2><a class="tautan" href="{{ route('pengumuman.index') }}">Semua</a></div>
                @forelse ($pengumuman as $p)
                    @include('partials.item-pengumuman')
                @empty
                    @include('partials.kosong', ['pesan' => 'Belum ada pengumuman.', 'ikon' => 'fa-bullhorn'])
                @endforelse
            </div>
        </div>
    </div>
</section>

<section class="bagian muda">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4"><h2 class="judul mb-0">Galeri Dokumentasi</h2><a class="tautan" href="{{ route('galeri') }}">Galeri dan video</a></div>
        @if ($galeri->isEmpty())
            @include('partials.kosong', ['pesan' => 'Foto dokumentasi akan ditampilkan setelah diunggah oleh UPTD.', 'ikon' => 'fa-images'])
        @else
            <div class="row g-3">@foreach ($galeri as $g)<div class="col-6 col-lg-3">@include('partials.foto')</div>@endforeach</div>
            @include('partials.lightbox')
        @endif
    </div>
</section>

<section class="bagian">
    <div class="container">
        <div class="kepala-bagian"><h2 class="judul">Kontak dan Lokasi</h2></div>
        @include('partials.info-kontak')
    </div>
</section>
@endsection
