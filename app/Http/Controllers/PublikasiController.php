<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Galeri;
use App\Models\Pengumuman;
use App\Models\Video;
use Illuminate\Http\Request;

class PublikasiController extends Controller
{
    public function berita()
    {
        return view('publikasi.berita', ['berita' => Berita::terbit()->latest('tanggal')->latest('id')->paginate(9)]);
    }

    public function beritaDetail(string $slug)
    {
        $berita = Berita::terbit()->where('slug', $slug)->firstOrFail();

        return view('publikasi.berita-detail', [
            'berita' => $berita,
            'lainnya' => Berita::terbit()->whereKeyNot($berita->id)->latest('tanggal')->take(4)->get(),
        ]);
    }

    public function pengumuman()
    {
        return view('publikasi.pengumuman', ['pengumuman' => Pengumuman::terbit()->orderByDesc('penting')->latest('tanggal')->paginate(10)]);
    }

    public function pengumumanDetail(string $slug)
    {
        return view('publikasi.pengumuman-detail', ['item' => Pengumuman::terbit()->with('dokumen')->where('slug', $slug)->firstOrFail()]);
    }

    public function dokumen(Request $request)
    {
        $kategori = $request->string('kategori')->toString();

        return view('publikasi.dokumen', [
            'dokumen' => Dokumen::when($kategori, fn ($q) => $q->where('kategori', $kategori))->latest('tanggal')->latest('id')->paginate(10)->withQueryString(),
            'daftarKategori' => Dokumen::distinct()->orderBy('kategori')->pluck('kategori'),
            'kategori' => $kategori,
        ]);
    }

    public function galeri()
    {
        return view('publikasi.galeri', [
            'foto' => Galeri::latest('tanggal')->latest('id')->paginate(12),
            'video' => Video::latest('id')->get(),
        ]);
    }
}
