<div class="kartu-jabatan {{ $j->pimpinan ? 'pimpinan' : '' }}">
    <div class="jab">{{ $j->nama }}</div>
    @forelse ($j->pegawai as $p)
        <div class="orang">
            @if ($p->foto)<img src="{{ berkas($p->foto) }}" alt="Foto {{ $p->nama }}">@else<span class="avatar"><i class="fa-solid fa-user"></i></span>@endif
            <span>{{ $p->nama }}</span>
        </div>
    @empty
        <div class="orang text-muted">Belum diisi</div>
    @endforelse
</div>
