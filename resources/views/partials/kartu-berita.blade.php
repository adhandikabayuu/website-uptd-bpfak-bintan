<article class="kartu-berita">
    <a href="{{ route('berita.show', $b->slug) }}">
        @if ($b->gambar)<img src="{{ berkas($b->gambar) }}" alt="{{ $b->judul }}" loading="lazy">@else<div class="tanpa-gambar"><i class="fa-regular fa-newspaper"></i></div>@endif
        <div class="isi">
            <time datetime="{{ $b->tanggal->toDateString() }}">{{ $b->tanggal->translatedFormat('d F Y') }}</time>
            <h3>{{ $b->judul }}</h3>
            <p>{{ \Illuminate\Support\Str::limit($b->ringkasan ?: html_entity_decode(strip_tags($b->isi)), 120) }}</p>
        </div>
    </a>
</article>
