@extends('layouts.app')
@section('judul', 'Nilai-Nilai Organisasi')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Nilai-Nilai Organisasi', 'induk' => 'Profil', 'sub' => 'BERSERI'])
<section class="bagian muda"><div class="container">@include('partials.kartu-nilai')</div></section>
@endsection
