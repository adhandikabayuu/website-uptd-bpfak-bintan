<div class="row g-4">
    <div class="col-lg-5" data-aos="fade-up">
        <div class="kotak-visi">
            <h3><i class="fa-solid fa-eye me-2"></i>Visi</h3>
            @forelse ($visiMisi->get('visi', []) as $v)<blockquote>“{{ $v->isi }}”</blockquote>@empty<p>Belum diisi.</p>@endforelse
        </div>
    </div>
    <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
        <div class="kartu h-100">
            <h3><i class="fa-solid fa-bullseye me-2"></i>Misi</h3>
            <ol class="misi">
                @forelse ($visiMisi->get('misi', []) as $m)<li>{{ $m->isi }}</li>@empty<li>Belum diisi.</li>@endforelse
            </ol>
        </div>
    </div>
</div>
