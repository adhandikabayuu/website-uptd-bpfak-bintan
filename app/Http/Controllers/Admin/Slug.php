<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;

class Slug
{
    /** Slug unik untuk URL berita/pengumuman. */
    public static function unik(string $model, string $judul): string
    {
        $dasar = Str::limit(Str::slug($judul), 180, "") ?: "konten";
        $slug = $dasar;
        for ($i = 2; $model::where("slug", $slug)->exists(); $i++) {
            $slug = "$dasar-$i";
        }

        return $slug;
    }
}
