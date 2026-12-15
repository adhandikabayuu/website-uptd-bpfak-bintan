@extends('layouts.app')
@section('judul', 'Dokumen')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Dokumen', 'induk' => 'Publikasi'])
<section class="bagian">
    <div class="container" style="max-width:960px">
        @if ($daftarKategori->count() > 1)
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a class="pil {{ $kategori === '' ? 'aktif' : '' }}" href="{{ route('dokumen') }}">Semua</a>
                @foreach ($daftarKategori as $k)<a class="pil {{ $kategori === $k ? 'aktif' : '' }}" href="{{ route('dokumen', ['kategori' => $k]) }}">{{ $k }}</a>@endforeach
            </div>
        @endif
        @forelse ($dokumen as $d)
            <div class="item-dokumen">
                <i class="fa-solid fa-file-pdf"></i>
                <div class="flex-grow-1">
                    <h2>{{ $d->judul }}</h2>
                    <small>{{ $d->kategori }}@if ($d->tanggal) · {{ $d->tanggal->translatedFormat('d F Y') }}@endif</small>
                    @if ($d->deskripsi)<p class="mb-0">{{ $d->deskripsi }}</p>@endif
                </div>
                @if ($d->file)
                    <a class="btn btn-sm btn-navy" href="{{ berkas($d->file) }}" download><i class="fa-solid fa-download me-1"></i>Unduh PDF</a>
                @else
                    <span class="pil">File belum tersedia</span>
                @endif
            </div>
        @empty
            @include('partials.kosong', ['pesan' => 'Belum ada dokumen.'])
        @endforelse
        <div class="mt-4">{{ $dokumen->links() }}</div>
    </div>
</section>
@endsection
