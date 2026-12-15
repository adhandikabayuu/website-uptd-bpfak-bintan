@extends('admin.layout')
@section('judul', 'Dashboard')
@section('konten')
<p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
<div class="row g-3 mb-4">
    @foreach ($statistik as [$label, $jumlah, $ikon, $rute])
        <div class="col-6 col-xl-3">
            <a class="statistik" href="{{ route("admin.$rute.index") }}"><i class="fa-solid {{ $ikon }}"></i><span><b>{{ $jumlah }}</b>{{ $label }}</span></a>
        </div>
    @endforeach
</div>
<div class="card">
    <div class="card-header fw-bold">Materi yang masih perlu dilengkapi</div>
    <div class="list-group list-group-flush">
        @forelse ($belum as [$label, $url])
            <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ $url }}"><span><i class="fa-regular fa-circle me-2 text-warning"></i>{{ $label }}</span><span class="text-primary">Lengkapi</span></a>
        @empty
            <div class="list-group-item"><i class="fa-solid fa-circle-check text-success me-2"></i>Semua materi utama sudah terisi.</div>
        @endforelse
    </div>
</div>
@endsection
