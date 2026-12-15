<?php

namespace App\Http\Controllers;

use App\Models\AlurOperasional;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Jabatan;
use App\Models\NilaiOrganisasi;
use App\Models\Pengumuman;
use App\Models\ProfilInstansi;
use App\Models\RiwayatSejarah;
use App\Models\VisiMisi;

class HalamanController extends Controller
{
    public function beranda()
    {
        return view('home', [
            'profil' => $this->profil(),
            'visiMisi' => $this->visiMisiData(),
            'nilai' => NilaiOrganisasi::orderBy('urutan')->get(),
            'jabatan' => $this->jabatanData(),
            'alur' => AlurOperasional::orderBy('urutan')->get(),
            'berita' => Berita::terbit()->latest('tanggal')->latest('id')->take(6)->get(),
            'pengumuman' => Pengumuman::terbit()->orderByDesc('penting')->latest('tanggal')->take(4)->get(),
            'galeri' => Galeri::latest('tanggal')->latest('id')->take(8)->get(),
        ]);
    }

    public function sejarah()
    {
        $riwayat = RiwayatSejarah::orderBy('urutan')->get()->groupBy('jenis');

        return view('profil.sejarah', [
            'profil' => $this->profil(),
            'kepemimpinan' => $riwayat->get('kepemimpinan', collect()),
            'perubahan' => $riwayat->get('perubahan_nama', collect()),
        ]);
    }

    public function nilai()
    {
        return view('profil.nilai', ['nilai' => NilaiOrganisasi::orderBy('urutan')->get()]);
    }

    public function visiMisi()
    {
        return view('profil.visi', ['visiMisi' => $this->visiMisiData(), 'profil' => $this->profil()]);
    }

    public function struktur()
    {
        return view('organisasi.struktur', ['jabatan' => $this->jabatanData(), 'profil' => $this->profil()]);
    }

    public function tugas()
    {
        return view('organisasi.tugas', ['jabatan' => Jabatan::with('pegawai', 'tugas')->orderBy('urutan')->get()]);
    }

    public function operasional()
    {
        return view('operasional.index', ['alur' => AlurOperasional::with('dokumen')->orderBy('urutan')->get()]);
    }

    public function kategori(string $kategori)
    {
        return view('operasional.kategori', [
            'kategori' => $kategori,
            'judul' => AlurOperasional::KATEGORI[$kategori],
            'alur' => AlurOperasional::with('dokumen')->where('kategori', $kategori)->orderBy('urutan')->get(),
        ]);
    }

    public function kontak()
    {
        return view('kontak');
    }

    private function profil(): ProfilInstansi
    {
        return ProfilInstansi::first() ?? new ProfilInstansi();
    }

    private function visiMisiData()
    {
        return VisiMisi::orderBy('urutan')->orderBy('id')->get()->groupBy('jenis');
    }

    private function jabatanData()
    {
        return Jabatan::with('pegawai')->orderBy('urutan')->get();
    }
}
