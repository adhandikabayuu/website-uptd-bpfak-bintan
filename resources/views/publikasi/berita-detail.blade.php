@extends('layouts.app')
@section('judul', $berita->judul)
@section('konten')
@include('partials.judul-halaman', ['judul' => $berita->judul, 'induk' => 'Berita', 'sub' => $berita->tanggal->translatedFormat('d F Y')])
<section class="bagian">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <article class="col-lg-8">
                @if ($berita->gambar)<img class="img-fluid rounded-4 mb-4" src="{{ berkas($berita->gambar) }}" alt="{{ $berita->judul }}">@endif
                <div class="teks-kaya">{!! $berita->isi !!}</div>
            </article>
            <aside class="col-lg-4">
                <div class="kartu">
                    <h3>Berita Lainnya</h3>
                    @forelse ($lainnya as $l)
                        <p><a href="{{ route('berita.show', $l->slug) }}">{{ $l->judul }}</a><br><small class="text-muted">{{ $l->tanggal->translatedFormat('d F Y') }}</small></p>
                    @empty
                        <p class="text-muted mb-0">Belum ada berita lain.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
