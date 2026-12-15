@extends('layouts.app')
@section('judul', 'Struktur Organisasi')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Struktur Organisasi', 'induk' => 'Organisasi'])
<section class="bagian muda">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
            @if ($profil->tipe_kelembagaan)<span class="pil">Kelembagaan {{ $profil->tipe_kelembagaan }}</span>@endif
            @if ($profil->dasar_pembentukan)<span class="pil">Dasar: {{ $profil->dasar_pembentukan }}</span>@endif
        </div>
        @include('partials.bagan')
    </div>
</section>
@endsection
