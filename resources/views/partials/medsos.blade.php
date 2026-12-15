@if ($kontak->facebook || $kontak->instagram || $kontak->youtube)
    <div class="d-flex gap-2 medsos">
        @foreach (['facebook' => 'fa-facebook-f', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube'] as $k => $i)
            @if ($kontak->$k)<a href="{{ $kontak->$k }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($k) }}"><i class="fa-brands {{ $i }}"></i></a>@endif
        @endforeach
    </div>
@else
    <p class="small mb-0">Media sosial belum tersedia.</p>
@endif
