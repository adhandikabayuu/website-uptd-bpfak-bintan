<button type="button" class="foto" data-bs-toggle="modal" data-bs-target="#lightbox" data-gambar="{{ berkas($g->gambar) }}" data-judul="{{ $g->judul }}">
    <img src="{{ berkas($g->gambar) }}" alt="{{ $g->judul }}" loading="lazy">
    <span>{{ $g->judul }}</span>
</button>
