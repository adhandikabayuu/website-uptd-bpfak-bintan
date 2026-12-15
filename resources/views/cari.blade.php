@extends('layouts.app')
@section('judul', 'Pencarian')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Pencarian Informasi'])
<section class="bagian">
    <div class="container" style="max-width:860px">
        <form action="{{ route('cari') }}" class="d-flex gap-2 mb-4" role="search">
            <input type="search" name="q" value="{{ $q }}" class="form-control form-control-lg" placeholder="Ketik kata kunci…" aria-label="Kata kunci" minlength="2" maxlength="100" required>
            <button class="btn btn-navy px-4">Cari</button>
        </form>
        @if (mb_strlen($q) < 2)
            <p class="text-muted">Masukkan minimal 2 huruf.</p>
        @else
            <p class="text-muted">{{ $hasil->count() }} hasil untuk “{{ $q }}”.</p>
            @forelse ($hasil as $h)
                <a class="hasil-cari" href="{{ $h->url }}"><small>{{ $h->jenis }}</small><strong>{{ $h->judul }}</strong><span>{{ $h->cuplikan }}</span></a>
            @empty
                @include('partials.kosong', ['pesan' => 'Tidak ada informasi yang cocok.', 'ikon' => 'fa-magnifying-glass'])
            @endforelse
        @endif
    </div>
</section>
@endsection
