@extends('layouts.app')
@section('judul', 'Berita')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Berita', 'induk' => 'Publikasi'])
<section class="bagian">
    <div class="container">
        <div class="row g-4">
            @forelse ($berita as $b)
                <div class="col-md-6 col-lg-4">@include('partials.kartu-berita')</div>
            @empty
                <div class="col-12">@include('partials.kosong', ['pesan' => 'Belum ada berita yang diterbitkan.', 'ikon' => 'fa-newspaper'])</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $berita->links() }}</div>
    </div>
</section>
@endsection
