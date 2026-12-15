@extends('layouts.app')
@section('judul', $item->judul)
@section('konten')
@include('partials.judul-halaman', ['judul' => $item->judul, 'induk' => 'Pengumuman', 'sub' => $item->tanggal->translatedFormat('d F Y')])
<section class="bagian">
    <div class="container" style="max-width:860px">
        <div class="teks-kaya">{!! $item->isi !!}</div>
        @if ($item->dokumen?->file)
            <a class="btn btn-navy mt-3" href="{{ berkas($item->dokumen->file) }}" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf me-1"></i>Lampiran: {{ $item->dokumen->judul }}</a>
        @endif
        <p class="mt-4"><a class="tautan" href="{{ route('pengumuman.index') }}"><i class="fa-solid fa-arrow-left"></i> Semua pengumuman</a></p>
    </div>
</section>
@endsection
