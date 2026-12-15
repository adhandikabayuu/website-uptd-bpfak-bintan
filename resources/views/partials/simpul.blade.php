<li>
    @include('partials.kartu-jabatan', ['j' => $j])
    @if ($anak->has($j->id) && $dalam < 6)
        <ul>
            @foreach ($anak[$j->id] as $c)
                @include('partials.simpul', ['j' => $c, 'anak' => $anak, 'dalam' => $dalam + 1])
            @endforeach
        </ul>
    @endif
</li>
