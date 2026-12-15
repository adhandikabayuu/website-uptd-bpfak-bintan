@extends('admin.layout')
@section('judul', $judul)
@section('konten')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form class="d-flex gap-2" role="search"><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari…" aria-label="Cari"><button class="btn btn-outline-secondary" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button></form>
    <a class="btn btn-primary" href="{{ route("admin.$rute.create") }}"><i class="fa-solid fa-plus me-1"></i>Tambah</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr>@foreach (array_keys($columns) as $h)<th>{{ $h }}</th>@endforeach<th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        @foreach ($columns as $nilai)<td>{{ $nilai($item) }}</td>@endforeach
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route("admin.$rute.edit", $item->id) }}"><i class="fa-solid fa-pen"></i> Ubah</a>
                            <form class="d-inline" method="post" action="{{ route("admin.$rute.destroy", $item->id) }}" data-konfirmasi="{{ $rute === 'jabatan' ? 'Hapus jabatan ini? Uraian tugasnya ikut terhapus.' : 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.' }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns) + 1 }}" class="text-center text-muted py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
