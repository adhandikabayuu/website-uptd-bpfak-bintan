<div class="kartu">
    <div class="row g-4">
        <div class="col-md-4">
            @if ($a->gambar)
                <img class="img-fluid rounded-3" src="{{ berkas($a->gambar) }}" alt="{{ $a->judul }}">
            @else
                <div class="ilustrasi" role="img" aria-label="Ilustrasi {{ $a->judul }}"><i class="fa-solid {{ $a->ikon }}"></i></div>
            @endif
        </div>
        <div class="col-md-8">
            <h3 class="mb-2">{{ $a->judul }}</h3>
            <p>{{ $a->ringkasan }}</p>
            @if ($a->penjelasan)<div class="teks-kaya">{!! $a->penjelasan !!}</div>@endif
            <div class="kotak-sop">
                <h4><i class="fa-solid fa-file-shield me-2"></i>SOP Resmi</h4>
                @if ($a->sop)<div class="teks-kaya">{!! $a->sop !!}</div>@endif
                @if ($a->dokumen?->file)
                    <a class="btn btn-sm btn-navy" href="{{ berkas($a->dokumen->file) }}" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf me-1"></i>{{ $a->dokumen->judul }}</a>
                @elseif ($a->dokumen)
                    <p class="mb-0">{{ $a->dokumen->judul }} (file PDF belum tersedia)</p>
                @elseif (! $a->sop)
                    <p class="mb-0 text-muted">SOP resmi belum tersedia.</p>
                @endif
            </div>
        </div>
    </div>
</div>
