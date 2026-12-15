@extends('layouts.app')
@section('judul', 'Pengumuman')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Pengumuman', 'induk' => 'Publikasi'])
<section class="bagian">
    <div class="container" style="max-width:860px">
        @forelse ($pengumuman as $p)
            @include('partials.item-pengumuman')
        @empty
            @include('partials.kosong', ['pesan' => 'Belum ada pengumuman.', 'ikon' => 'fa-bullhorn'])
        @endforelse
        <div class="mt-4">{{ $pengumuman->links() }}</div>
    </div>
</section>
@endsection
