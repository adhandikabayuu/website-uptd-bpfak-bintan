<a class="item-pengumuman" href="{{ route('pengumuman.show', $p->slug) }}">
    <span class="tgl"><b>{{ $p->tanggal->format('d') }}</b>{{ $p->tanggal->translatedFormat('M Y') }}</span>
    <span class="flex-grow-1">{{ $p->judul }} @if ($p->penting)<em class="lencana">Penting</em>@endif</span>
    <i class="fa-solid fa-chevron-right"></i>
</a>
