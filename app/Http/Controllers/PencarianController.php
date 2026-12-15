<?php

namespace App\Http\Controllers;

use App\Models;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PencarianController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim(Str::limit($request->string('q')->toString(), 100, ''));

        return view('cari', ['q' => $q, 'hasil' => mb_strlen($q) >= 2 ? $this->cari($q) : collect()]);
    }

    private function cari(string $q)
    {
        $pola = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q).'%';
        $mirip = fn (array $kolom) => function ($query) use ($kolom, $pola) {
            $query->where(function ($w) use ($kolom, $pola) {
                foreach ($kolom as $k) {
                    $w->orWhereRaw("$k LIKE ? ESCAPE '!'", [$pola]);
                }
            });
        };
        $hasil = collect();
        $tambah = function (string $jenis, $items, callable $petakan) use ($hasil) {
            foreach ($items as $item) {
                [$judul, $teks, $url] = $petakan($item);
                $hasil->push((object) [
                    'jenis' => $jenis,
                    'judul' => $judul,
                    'cuplikan' => Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', (string) $teks)))), 160),
                    'url' => $url,
                ]);
            }
        };

        $tambah('Profil', Models\ProfilInstansi::tap($mirip(['nama', 'ringkasan', 'tentang', 'sejarah', 'komitmen', 'dasar_pembentukan']))->get(),
            fn ($p) => ['Sejarah dan Profil Instansi', $p->ringkasan, route('profil.sejarah')]);
        $tambah('Sejarah', Models\RiwayatSejarah::tap($mirip(['periode', 'judul', 'keterangan']))->get(),
            fn ($r) => [$r->judul, $r->periode.'. '.$r->keterangan, route('profil.sejarah')]);
        $tambah('Nilai Organisasi', Models\NilaiOrganisasi::tap($mirip(['nama', 'deskripsi']))->get(),
            fn ($n) => [$n->nama, $n->deskripsi, route('profil.nilai')]);
        $tambah('Visi, Misi, Motto', Models\VisiMisi::tap($mirip(['isi']))->get(),
            fn ($v) => [ucfirst($v->jenis), $v->isi, route('profil.visi')]);
        $tambah('Organisasi', Models\Pegawai::with('jabatan')->where(fn ($w) => $w->where($mirip(['nama']))->orWhereHas('jabatan', $mirip(['nama'])))->get(),
            fn ($p) => [$p->nama, $p->jabatan?->nama, route('organisasi.struktur')]);
        $tambah('Pembagian Tugas', Models\PembagianTugas::tap($mirip(['judul', 'uraian']))->get(),
            fn ($t) => [$t->judul, $t->uraian, route('organisasi.tugas')]);
        $tambah('Operasional', Models\AlurOperasional::tap($mirip(['judul', 'ringkasan', 'penjelasan', 'sop']))->get(),
            fn ($a) => [$a->judul, $a->ringkasan, route('operasional.kategori', $a->kategori)]);
        $tambah('Berita', Models\Berita::terbit()->tap($mirip(['judul', 'ringkasan', 'isi']))->latest('tanggal')->take(30)->get(),
            fn ($b) => [$b->judul, $b->ringkasan ?: $b->isi, route('berita.show', $b->slug)]);
        $tambah('Pengumuman', Models\Pengumuman::terbit()->tap($mirip(['judul', 'isi']))->latest('tanggal')->take(30)->get(),
            fn ($p) => [$p->judul, $p->isi, route('pengumuman.show', $p->slug)]);
        $tambah('Dokumen', Models\Dokumen::tap($mirip(['judul', 'nomor', 'kategori', 'deskripsi']))->get(),
            fn ($d) => [$d->judul, $d->deskripsi, route('dokumen')]);
        $tambah('Galeri', Models\Galeri::tap($mirip(['judul', 'keterangan']))->take(30)->get(),
            fn ($g) => [$g->judul, $g->keterangan, route('galeri')]);
        $tambah('Video', Models\Video::tap($mirip(['judul', 'keterangan']))->take(30)->get(),
            fn ($v) => [$v->judul, $v->keterangan, route('galeri').'#video']);
        $tambah('Kontak', Models\Kontak::tap($mirip(['alamat', 'email', 'telepon']))->get(),
            fn ($k) => ['Kontak Kami', $k->alamat, route('kontak')]);

        return $hasil;
    }
}
