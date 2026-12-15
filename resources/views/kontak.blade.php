@extends('layouts.app')
@section('judul', 'Kontak Kami')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Kontak Kami'])
<section class="bagian"><div class="container">@include('partials.info-kontak')</div></section>
@endsection
