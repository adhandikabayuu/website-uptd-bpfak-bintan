<footer class="kaki">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex gap-3 align-items-center mb-3">
                    <img src="{{ $situs->logo ? berkas($situs->logo) : asset('img/lambang.svg') }}" alt="" width="52" height="52">
                    <strong class="text-white">{{ $situs->nama_situs }}</strong>
                </div>
                <p class="mb-2 text-emas">{{ $situs->subjudul }}</p>
                <p class="small mb-0">Unit Pelaksana Teknis Daerah di bawah Dinas Kesehatan Kabupaten Bintan.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h2>Tautan</h2>
                <ul class="list-unstyled">
                    <li><a href="{{ route('profil.sejarah') }}">Profil Instansi</a></li>
                    <li><a href="{{ route('organisasi.struktur') }}">Struktur Organisasi</a></li>
                    <li><a href="{{ route('operasional') }}">Alur Operasional</a></li>
                    <li><a href="{{ route('berita.index') }}">Berita</a></li>
                    <li><a href="{{ route('dokumen') }}">Dokumen</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h2>Kontak</h2>
                <ul class="list-unstyled">
                    <li><i class="fa-solid fa-location-dot me-2"></i>{{ $kontak->alamat }}</li>
                    <li><i class="fa-solid fa-phone me-2"></i>{{ $kontak->telepon ?: 'Telepon belum tersedia' }}</li>
                    @if ($kontak->email)<li class="text-break"><i class="fa-regular fa-envelope me-2"></i><a href="mailto:{{ $kontak->email }}">{{ $kontak->email }}</a></li>@endif
                </ul>
                @include('partials.medsos')
            </div>
        </div>
        <div class="bawah d-flex flex-wrap justify-content-between gap-2">
            <span>© {{ date('Y') }} {{ $situs->teks_footer ?: $situs->nama_situs }}</span>
            <a href="{{ route('login') }}">Login Admin</a>
        </div>
    </div>
</footer>
