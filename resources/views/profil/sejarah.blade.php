@extends('layouts.app')
@section('judul', 'Sejarah dan Profil Instansi')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Sejarah dan Profil Instansi', 'induk' => 'Profil'])
<section class="bagian">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                @if ($profil->gambar)<img class="img-fluid rounded-4 mb-4" src="{{ berkas($profil->gambar) }}" alt="{{ $profil->nama }}">@endif
                <h2 class="judul">Profil Instansi</h2>
                <div class="teks-kaya">{!! $profil->tentang !!}</div>
                <h2 class="judul mt-5">Sejarah</h2>
                <div class="teks-kaya">{!! $profil->sejarah !!}</div>
                <h2 class="judul mt-5">Komitmen Kami</h2>
                <div class="teks-kaya">{!! $profil->komitmen !!}</div>
            </div>
            <aside class="col-lg-4">
                <div class="kartu">
                    <h3>Sejarah Kepemimpinan</h3>
                    <ol class="linimasa">
                        @forelse ($kepemimpinan as $r)<li><time>{{ $r->periode }}</time><strong>{{ $r->judul }}</strong>@if ($r->keterangan)<span>{{ $r->keterangan }}</span>@endif</li>@empty<li>Belum diisi.</li>@endforelse
                    </ol>
                </div>
                <div class="kartu mt-4">
                    <h3>Perubahan Nama</h3>
                    <ol class="linimasa">
                        @forelse ($perubahan as $r)<li><time>{{ $r->periode }}</time><strong>{{ $r->judul }}</strong>@if ($r->keterangan)<span>{{ $r->keterangan }}</span>@endif</li>@empty<li>Belum diisi.</li>@endforelse
                    </ol>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
