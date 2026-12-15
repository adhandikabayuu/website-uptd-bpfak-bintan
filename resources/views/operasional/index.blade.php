@extends('layouts.app')
@section('judul', 'Operasional')
@section('konten')
@include('partials.judul-halaman', ['judul' => 'Alur Operasional', 'induk' => 'Operasional', 'sub' => 'Pilih tahap untuk melihat penjelasannya.'])
<section class="bagian">
    <div class="container">
        @include('partials.peringatan-alur')
        @if ($alur->isEmpty())
            @include('partials.kosong', ['pesan' => 'Alur operasional belum diisi.'])
        @else
            <div class="row g-4 mt-1">
                <div class="col-lg-4">
                    <div class="diagram nav flex-column" role="tablist" aria-orientation="vertical">
                        @foreach ($alur as $a)
                            <button class="simpul-alur {{ $loop->first ? 'active' : '' }}" id="tab-{{ $a->id }}" data-bs-toggle="pill" data-bs-target="#tahap-{{ $a->id }}" type="button" role="tab" aria-controls="tahap-{{ $a->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                <span class="no">{{ $loop->iteration }}</span><i class="fa-solid {{ $a->ikon }}"></i><span>{{ $a->judul }}</span>
                            </button>
                            @unless ($loop->last)<span class="panah" aria-hidden="true"><i class="fa-solid fa-arrow-down"></i></span>@endunless
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="tab-content menempel">
                        @foreach ($alur as $a)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tahap-{{ $a->id }}" role="tabpanel" aria-labelledby="tab-{{ $a->id }}">
                                @include('partials.detail-tahap')
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
