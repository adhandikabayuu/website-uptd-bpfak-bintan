<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $statistik = [
            ['Berita', Models\Berita::count(), 'fa-newspaper', 'berita'],
            ['Pengumuman', Models\Pengumuman::count(), 'fa-bullhorn', 'pengumuman'],
            ['Dokumen', Models\Dokumen::count(), 'fa-file-pdf', 'dokumen'],
            ['Foto', Models\Galeri::count(), 'fa-images', 'galeri'],
            ['Video', Models\Video::count(), 'fa-video', 'video'],
            ['Pegawai', Models\Pegawai::count(), 'fa-users', 'pegawai'],
            ['Jabatan', Models\Jabatan::count(), 'fa-sitemap', 'jabatan'],
            ['Tahap alur', Models\AlurOperasional::count(), 'fa-diagram-project', 'alur'],
        ];

        $kontak = Models\Kontak::first();
        $situs = Models\Pengaturan::first();
        $belum = array_filter([
            ! $situs?->logo ? ['Logo resmi instansi', route('admin.pengaturan.edit')] : null,
            ! $situs?->gambar_hero ? ['Foto utama beranda', route('admin.pengaturan.edit')] : null,
            ! $kontak?->telepon ? ['Nomor telepon', route('admin.kontak.edit')] : null,
            ! ($kontak?->facebook || $kontak?->instagram || $kontak?->youtube) ? ['Akun media sosial', route('admin.kontak.edit')] : null,
            Models\Dokumen::whereNull('file')->exists() ? ['File PDF untuk sebagian dokumen', route('admin.dokumen.index')] : null,
            ! Models\PembagianTugas::exists() ? ['Uraian pembagian tugas', route('admin.tugas.index')] : null,
            Models\AlurOperasional::whereNull('sop')->whereNull('dokumen_id')->exists() ? ['SOP resmi untuk tahap operasional', route('admin.alur.index')] : null,
            ! Models\Jabatan::whereNotNull('parent_id')->exists() ? ['Konfirmasi hubungan hierarki jabatan', route('admin.jabatan.index')] : null,
        ]);

        return view('admin.dashboard', compact('statistik', 'belum'));
    }
}
