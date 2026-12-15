@php
    $adaHierarki = $jabatan->contains(fn ($j) => $j->parent_id !== null);
    $anak = $jabatan->groupBy('parent_id');
    if ($adaHierarki) {
        $akar = $jabatan->filter(fn ($j) => ! $j->parent_id && ($j->pimpinan || $anak->has($j->id)));
        $lepas = $jabatan->filter(fn ($j) => ! $j->parent_id && ! $j->pimpinan && ! $anak->has($j->id));
    } else {
        $akar = $jabatan->where('pimpinan', true);
        $lepas = $jabatan->where('pimpinan', false);
    }
@endphp
@if ($jabatan->isEmpty())
    @include('partials.kosong', ['pesan' => 'Data struktur organisasi belum tersedia.'])
@else
    <div class="bagan-gulir">
        @if ($akar->isNotEmpty())
            <ul class="bagan">
                @foreach ($akar as $j)
                    @include('partials.simpul', ['j' => $j, 'anak' => $anak, 'dalam' => 0])
                @endforeach
            </ul>
        @endif
    </div>
    @if ($lepas->isNotEmpty())
        <div class="row g-3 justify-content-center mt-2">
            @foreach ($lepas as $j)
                <div class="col-sm-6 col-lg-4">@include('partials.kartu-jabatan', ['j' => $j])</div>
            @endforeach
        </div>
    @endif
    @unless ($adaHierarki)
        <p class="catatan mt-4"><i class="fa-solid fa-circle-info"></i> Garis hubungan antarjabatan belum ditampilkan karena masih menunggu konfirmasi resmi UPTD.</p>
    @endunless
@endif
