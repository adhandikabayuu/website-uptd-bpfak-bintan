@extends('admin.layout')
@section('judul', $judul)
@section('konten')
<form method="post" action="{{ $aksi }}" enctype="multipart/form-data" class="card card-body" style="max-width:920px">
    @csrf
    @if ($item->exists || isset($ubah)) @method('PUT') @endif
    @foreach ($fields as $f)
        @php
            $n = $f['name'];
            $wajib = in_array('required', $f['rules'], true);
            $bawaan = $item->exists ? $item->$n : ($item->$n ?? match (true) { $n === 'terbit' => true, $n === 'tanggal' && $wajib => now(), $n === 'ikon' => 'fa-box', default => null });
            if ($bawaan instanceof \DateTimeInterface) $bawaan = $bawaan->format('Y-m-d');
            $nilai = in_array($f['type'], ['image', 'pdf']) ? null : old($n, $bawaan);
            $kelas = $errors->has($n) ? ' is-invalid' : '';
        @endphp
        <div class="mb-3">
            @if ($f['type'] === 'checkbox')
                <div class="form-check form-switch">
                    <input type="hidden" name="{{ $n }}" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="f-{{ $n }}" name="{{ $n }}" value="1" @checked($nilai)>
                    <label class="form-check-label" for="f-{{ $n }}">{{ $f['label'] }}</label>
                </div>
            @else
                <label class="form-label fw-semibold" for="f-{{ $n }}">{{ $f['label'] }} @if ($wajib)<span class="text-danger">*</span>@endif</label>
                @if ($f['type'] === 'textarea')
                    <textarea class="form-control{{ $kelas }}" id="f-{{ $n }}" name="{{ $n }}" rows="3" @required($wajib)>{{ $nilai }}</textarea>
                @elseif ($f['type'] === 'richtext')
                    <textarea class="form-control editor{{ $kelas }}" id="f-{{ $n }}" name="{{ $n }}" rows="8">{{ $nilai }}</textarea>
                @elseif ($f['type'] === 'select')
                    <select class="form-select{{ $kelas }}" id="f-{{ $n }}" name="{{ $n }}" @required($wajib)>
                        <option value="">— Pilih / kosongkan —</option>
                        @foreach ($f['options'] as $k => $label)<option value="{{ $k }}" @selected((string) $nilai === (string) $k)>{{ $label }}</option>@endforeach
                    </select>
                @elseif (in_array($f['type'], ['image', 'pdf']))
                    @if ($item->$n)
                        <div class="mb-2">
                            @if ($f['type'] === 'image')<img class="pratinjau" src="{{ berkas($item->$n) }}" alt="Gambar saat ini">
                            @else<a href="{{ berkas($item->$n) }}" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf me-1"></i>Lihat file saat ini</a>@endif
                            @unless ($wajib)
                                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="hapus_{{ $n }}" value="1" id="h-{{ $n }}"><label class="form-check-label small" for="h-{{ $n }}">Hapus berkas saat ini</label></div>
                            @endunless
                        </div>
                    @endif
                    <input type="file" class="form-control{{ $kelas }}" id="f-{{ $n }}" name="{{ $n }}" accept="{{ $f['type'] === 'pdf' ? 'application/pdf' : 'image/jpeg,image/png,image/webp' }}" @required($wajib)>
                    @if ($f['type'] === 'image')<div class="form-text">JPG, PNG, atau WEBP, maksimal 4 MB.</div>@endif
                @else
                    <input type="{{ $f['type'] }}" class="form-control{{ $kelas }}" id="f-{{ $n }}" name="{{ $n }}" value="{{ $nilai }}" @required($wajib) @if($f['type'] === 'number') min="0" @endif>
                @endif
            @endif
            @if ($f['help'])<div class="form-text">{{ $f['help'] }}</div>@endif
            @error($n)<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
    @endforeach
    <div class="d-flex gap-2">
        <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan</button>
        @if ($kembali)<a class="btn btn-outline-secondary" href="{{ $kembali }}">Batal</a>@endif
    </div>
</form>
@endsection
