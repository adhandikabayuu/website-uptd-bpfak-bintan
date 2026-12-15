@extends('layouts.app')
@section('judul', 'Pembagian Tugas')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Pembagian Tugas', 'induk' => 'Organisasi'])
<section class="bagian">
    <div class="container" style="max-width:920px">
        <div class="accordion" id="tugas">
            @forelse ($jabatan as $j)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#j{{ $j->id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                            <span><strong>{{ $j->nama }}</strong><small class="d-block text-muted">{{ $j->pegawai->pluck('nama')->join('; ') }}</small></span>
                        </button>
                    </h2>
                    <div id="j{{ $j->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#tugas">
                        <div class="accordion-body">
                            @forelse ($j->tugas as $t)
                                <h3 class="h6 fw-bold">{{ $t->judul }}</h3>
                                <div class="teks-kaya">{!! $t->uraian !!}</div>
                            @empty
                                <p class="text-muted mb-0">Uraian tugas resmi belum tersedia.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @empty
                @include('partials.kosong', ['pesan' => 'Data jabatan belum tersedia.'])
            @endforelse
        </div>
    </div>
</section>
@endsection
