@extends('admin.layout')
@section('judul', 'Akun Saya')
@section('konten')
<form method="post" action="{{ route('admin.akun.update') }}" class="card card-body" style="max-width:560px">
    @csrf @method('PUT')
    @foreach ([['name', 'Nama', 'text', $user->name, true], ['email', 'Email', 'email', $user->email, true], ['password_lama', 'Kata sandi saat ini', 'password', null, true], ['password', 'Kata sandi baru (kosongkan jika tidak diganti)', 'password', null, false], ['password_confirmation', 'Ulangi kata sandi baru', 'password', null, false]] as [$n, $l, $t, $v, $wajib])
        <div class="mb-3"><label class="form-label fw-semibold" for="{{ $n }}">{{ $l }}</label><input type="{{ $t }}" class="form-control" id="{{ $n }}" name="{{ $n }}" value="{{ $t === 'password' ? '' : old($n, $v) }}" @required($wajib)></div>
    @endforeach
    <div class="form-text mb-3">Kata sandi baru minimal 10 karakter, berisi huruf dan angka.</div>
    <button class="btn btn-primary align-self-start">Simpan</button>
</form>
@endsection
