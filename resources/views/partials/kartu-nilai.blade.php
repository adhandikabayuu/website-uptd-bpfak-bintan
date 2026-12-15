<div class="row g-3 justify-content-center">
    @forelse ($nilai as $n)
        <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 70 }}">
            <article class="kartu-nilai">
                <span class="huruf" aria-hidden="true">{{ $n->huruf }}</span>
                <i class="fa-solid {{ $n->ikon }}"></i>
                <h3>{{ $n->nama }}</h3>
                <p>{{ $n->deskripsi }}</p>
            </article>
        </div>
    @empty
        <div class="col-12">@include('partials.kosong', ['pesan' => 'Nilai organisasi belum diisi.'])</div>
    @endforelse
</div>
