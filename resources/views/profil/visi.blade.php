@extends('layouts.app')
@section('judul', 'Visi, Misi dan Motto')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Visi, Misi dan Motto', 'induk' => 'Profil'])
<section class="bagian">
    <div class="container">
        @include('partials.visi-misi')
        @foreach ($visiMisi->get('motto', []) as $m)
            <div class="motto" data-aos="fade-up"><span>Motto</span><p>“{{ $m->isi }}”</p></div>
        @endforeach
    </div>
</section>
@endsection
