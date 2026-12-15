<div class="row g-4">
    <div class="col-lg-5">
        <div class="kartu h-100">
            <dl class="daftar-kontak">
                <dt><i class="fa-solid fa-location-dot"></i> Alamat</dt><dd>{{ $kontak->alamat }}</dd>
                <dt><i class="fa-solid fa-phone"></i> Telepon</dt>
                <dd>@if ($kontak->telepon)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $kontak->telepon) }}">{{ $kontak->telepon }}</a>@else Belum tersedia @endif</dd>
                <dt><i class="fa-regular fa-envelope"></i> Email</dt>
                <dd class="text-break">@if ($kontak->email)<a href="mailto:{{ $kontak->email }}">{{ $kontak->email }}</a>@else Belum tersedia @endif</dd>
                <dt><i class="fa-regular fa-clock"></i> Jam Layanan</dt>
                <dd>Senin–Kamis: {{ $kontak->jam_senin_kamis }}<br>Jumat: {{ $kontak->jam_jumat }}<br>Sabtu, Minggu dan hari libur nasional: {{ $kontak->jam_libur }}</dd>
                <dt><i class="fa-solid fa-share-nodes"></i> Media Sosial</dt><dd>@include('partials.medsos')</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-7">
        @if ($kontak->peta_lokasi)
            <iframe class="peta" title="Peta lokasi" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q={{ urlencode($kontak->peta_lokasi) }}&output=embed"></iframe>
            <p class="small text-muted mt-2 mb-0">Peta menunjukkan perkiraan area berdasarkan kata kunci “{{ $kontak->peta_lokasi }}”. <a target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($kontak->peta_lokasi) }}">Buka di Google Maps</a></p>
        @else
            @include('partials.kosong', ['pesan' => 'Lokasi peta belum diatur.', 'ikon' => 'fa-map'])
        @endif
    </div>
</div>
