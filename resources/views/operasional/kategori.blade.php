@extends('layouts.app')
@section('judul', $judul)
@section('konten')
@include('partials.judul-halaman', ['judul' => $judul, 'induk' => 'Operasional'])
<section class="bagian">
    <div class="container">
        @include('partials.peringatan-alur')
        @forelse ($alur as $a)
            <div class="mt-4" data-aos="fade-up">@include('partials.detail-tahap')</div>
        @empty
            @include('partials.kosong', ['pesan' => 'Materi tahap ini belum diisi.'])
        @endforelse
        <div class="text-center mt-4"><a class="btn btn-navy" href="{{ route('operasional') }}">Lihat diagram alur lengkap</a></div>
    </div>
</section>
@endsection
