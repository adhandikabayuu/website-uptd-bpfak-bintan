@extends('layouts.app')
@section('judul', 'Galeri dan Video')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Galeri dan Video', 'induk' => 'Publikasi'])
<section class="bagian">
    <div class="container">
        <h2 class="judul">Galeri Foto</h2>
        @if ($foto->isEmpty())
            @include('partials.kosong', ['pesan' => 'Foto dokumentasi akan ditampilkan setelah diunggah oleh UPTD.', 'ikon' => 'fa-images'])
        @else
            <div class="row g-3">@foreach ($foto as $g)<div class="col-6 col-lg-3">@include('partials.foto')</div>@endforeach</div>
            <div class="mt-4">{{ $foto->links() }}</div>
            @include('partials.lightbox')
        @endif
    </div>
</section>
<section class="bagian muda" id="video">
    <div class="container">
        <h2 class="judul">Video</h2>
        <div class="row g-4">
            @forelse ($video as $v)
                @php($yt = \App\Models\Video::youtubeId($v->url))
                <div class="col-md-6">
                    @if ($yt)
                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden"><iframe src="https://www.youtube-nocookie.com/embed/{{ $yt }}" title="{{ $v->judul }}" allow="encrypted-media; picture-in-picture" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
                    @endif
                    <h3 class="h6 mt-2 mb-1">{{ $v->judul }}</h3>
                    <p class="small text-muted mb-0">{{ $v->keterangan }}</p>
                </div>
            @empty
                <div class="col-12">@include('partials.kosong', ['pesan' => 'Belum ada video.', 'ikon' => 'fa-video'])</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
