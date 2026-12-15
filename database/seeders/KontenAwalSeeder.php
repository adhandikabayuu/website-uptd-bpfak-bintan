<?php

namespace Database\Seeders;

use App\Models\AlurOperasional;
use App\Models\Dokumen;
use App\Models\Jabatan;
use App\Models\Kontak;
use App\Models\NilaiOrganisasi;
use App\Models\Pegawai;
use App\Models\Pengaturan;
use App\Models\ProfilInstansi;
use App\Models\RiwayatSejarah;
use App\Models\VisiMisi;
use Illuminate\Database\Seeder;

/**
 * Konten awal resmi sesuai data yang diberikan UPTD.
 * Hanya diisi sekali; perubahan selanjutnya dilakukan lewat dashboard admin.
 */
class KontenAwalSeeder extends Seeder
{
    public function run(): void
    {
        if (ProfilInstansi::exists()) {
            return;
        }

        $nama = 'UPTD Balai Pengelolaan Farmasi dan Alat Kesehatan Kabupaten Bintan';

        Pengaturan::create([
            'nama_situs' => $nama,
            'nama_singkat' => 'UPTD BPFAK Bintan',
            'subjudul' => 'BERSERI Melayani Negeri, Bermutu untuk Masyarakat Sehat.',
            'deskripsi_meta' => 'Website resmi '.$nama.'.',
        ]);

        ProfilInstansi::create([
            'nama' => $nama,
            'ringkasan' => $nama.' adalah Unit Pelaksana Teknis Daerah di bawah Dinas Kesehatan Kabupaten Bintan.',
            'tentang' => '<p>'.$nama.' adalah Unit Pelaksana Teknis Daerah di bawah Dinas Kesehatan Kabupaten Bintan.</p>'
                .'<p>Bertugas mengelola sediaan farmasi, vaksin, alat kesehatan, dan perbekalan kesehatan lainnya agar tersedia, bermutu, dan tepat sasaran.</p>',
            'sejarah' => '<p>Lokasi awal berdirinya gudang farmasi berada di belakang Kantor Departemen Kesehatan (Kandepkes) lama, samping Polres Bt.5 atas Kota Tanjungpinang.</p>'
                .'<p>Kemudian berpindah ke Bintan Buyu, area perkantoran Pemerintah Kabupaten Bintan pada tahun 2016.</p>',
            'komitmen' => '<p>'.'UPTD Balai Pengelolaan Farmasi dan Alat Kesehatan Kabupaten Bintan menyadari bahwa pengelolaan farmasi dan alat kesehatan bukanlah sekadar pekerjaan administratif, melainkan sebuah bentuk pengabdian yang berdampak langsung pada keselamatan dan kesehatan masyarakat.</p>'
                .'<p>Setiap obat, vaksin, dan alat kesehatan yang dikelola dan disalurkan dengan baik akan menjadi penentu keberhasilan pelayanan kesehatan di Puskesmas dan fasilitas kesehatan lainnya.</p>'
                .'<p>UPTD berkomitmen untuk meningkatkan kualitas pelayanan melalui pengelolaan yang tertib, transparan, akuntabel, dan sesuai standar yang berlaku.</p>'
                .'<p>Dengan semangat BERSERI, UPTD akan terus berupaya menjamin ketersediaan obat dan alat kesehatan yang bermutu, aman, dan berkhasiat untuk masyarakat Kabupaten Bintan.</p>',
            'dasar_pembentukan' => 'Peraturan Bupati Bintan Nomor 13 Tahun 2018 tanggal 18 Maret 2018',
            'tipe_kelembagaan' => 'Tipe A',
        ]);

        $kepemimpinan = [
            ['Awal berdiri', 'Drs. Amirullah, Apt.', 'Gudang Farmasi di bawah organisasi Kantor Departemen Kesehatan.'],
            ['2003–2005', 'Dra. Cori Andayani, Apt.', null],
            ['2005–2011', 'Sumiyati, S.Si., Apt.', null],
            ['2011–2014', 'Salman, S.IP.', null],
            ['2014–sekarang', 'Tria Handayani, S.Farm., Apt.', null],
        ];
        foreach ($kepemimpinan as $i => [$periode, $judul, $ket]) {
            RiwayatSejarah::create(['jenis' => 'kepemimpinan', 'periode' => $periode, 'judul' => $judul, 'keterangan' => $ket, 'urutan' => $i + 1]);
        }

        $perubahan = [
            ['Semula', 'Instalasi Farmasi Kabupaten Kepulauan Riau', null],
            ['2008', 'Instalasi Farmasi Kabupaten Bintan', null],
            ['2017', 'UPTD Balai Pengelolaan Farmasi dan Alat Kesehatan Kabupaten Bintan', 'Menjadi struktur organisasi UPTD.'],
            ['2018', 'Pembentukan berdasarkan Peraturan Bupati', 'Peraturan Bupati Bintan Nomor 13 Tahun 2018 tanggal 18 Maret 2018.'],
        ];
        foreach ($perubahan as $i => [$periode, $judul, $ket]) {
            RiwayatSejarah::create(['jenis' => 'perubahan_nama', 'periode' => $periode, 'judul' => $judul, 'keterangan' => $ket, 'urutan' => $i + 1]);
        }

        $nilai = [
            ['B', 'Berani', 'Melayani dengan baik, jujur dan transparan.', 'fa-shield-halved'],
            ['E', 'Empati', 'Peduli pada kebutuhan fasilitas kesehatan dan mitra kerja.', 'fa-hand-holding-heart'],
            ['R', 'Ramah', 'Melayani dengan baik serta sopan terhadap fasilitas kesehatan dan mitra yang datang.', 'fa-face-smile'],
            ['S', 'Sigap', 'Cepat dan tepat dalam melayani permintaan obat dan alat kesehatan, serta menjaga mutu obat agar aman, berkhasiat, dan bermutu sampai ke tangan masyarakat.', 'fa-bolt'],
            ['E', 'Etika', 'Bekerja sesuai aturan, norma, dan tata nilai yang berlaku.', 'fa-scale-balanced'],
            ['R', 'Responsif', 'Cepat tanggap terhadap kebutuhan pelayanan.', 'fa-comments'],
            ['I', 'Ikhlas', 'Mengabdi dengan ikhlas, demi terwujudnya masyarakat yang sehat.', 'fa-heart'],
        ];
        foreach ($nilai as $i => [$huruf, $n, $d, $ikon]) {
            NilaiOrganisasi::create(['huruf' => $huruf, 'nama' => $n, 'deskripsi' => $d, 'ikon' => $ikon, 'urutan' => $i + 1]);
        }

        $visiMisi = [
            ['visi', 'Terwujudnya Pengelolaan Farmasi dan Alat kesehatan yang BERSERI. Bermutu, dan Terpercaya untuk masyarakat yang sehat'],
            ['misi', 'Melaksanakan pengelolaan, penatausahaan, pemberian pelayanan kefarmasian dan pengelolaan Sediaan Farmasi, Perbekalan Kesehatan, Vaksin sesuai dengan perundang-undangan.'],
            ['misi', 'Menyediakan dan menjamin keamanan, khasiat dan mutu Sediaan Farmasi, Perbekalan Kesehatan dan Vaksin.'],
            ['misi', 'Memastikan pendistribusian Sediaan Farmasi, Perbekalan Kesehatan dan Vaksin sesuai dengan Standar Operasional Prosedur dan ketentuan yang berlaku.'],
            ['motto', 'BERSERI Melayani Negeri, Bermutu untuk Masyarakat Sehat'],
        ];
        foreach ($visiMisi as $i => [$jenis, $isi]) {
            VisiMisi::create(['jenis' => $jenis, 'isi' => $isi, 'urutan' => $i]);
        }

        // Hubungan hierarki (parent_id) sengaja dikosongkan sampai dikonfirmasi UPTD.
        $struktur = [
            'Kepala UPTD' => ['Tria Handayani, S.Farm., Apt.'],
            'Apoteker Ahli Pertama' => ['apt. Nila Nurmalasari, S.Farm.'],
            'Plt. Kepala Sub Bagian Tata Usaha' => ['Evi Sriwati Purba, SKM.'],
            'Pengadministrasi Perkantoran' => ['Samsul Edi'],
            'PPPK Penata Layanan Operasional' => ['Neny Bangun Lestari, S.H.'],
            'PPPK Operator Layanan Operasional' => ['Ria Septiani', 'Jodi Syahindrawan, S.M.'],
        ];
        $urut = 0;
        foreach ($struktur as $jabatan => $orang) {
            $j = Jabatan::create(['nama' => $jabatan, 'pimpinan' => $jabatan === 'Kepala UPTD', 'urutan' => ++$urut]);
            foreach ($orang as $i => $n) {
                Pegawai::create(['nama' => $n, 'jabatan_id' => $j->id, 'urutan' => $urut * 10 + $i]);
            }
        }

        Dokumen::create([
            'judul' => 'Peraturan Bupati Bintan Nomor 13 Tahun 2018',
            'kategori' => 'Peraturan',
            'nomor' => '13 Tahun 2018',
            'tanggal' => '2018-03-18',
            'deskripsi' => 'Dasar pembentukan '.$nama.'.',
        ]);

        // Rancangan awal alur (belum SOP resmi).
        $alur = [
            ['penerimaan', 'Penerimaan Barang', 'fa-truck-ramp-box', 'Sediaan farmasi, vaksin, alat kesehatan, dan perbekalan kesehatan diterima beserta dokumen pengirimannya.'],
            ['penerimaan', 'Pemeriksaan dan Verifikasi', 'fa-clipboard-check', 'Jenis, jumlah, kondisi fisik, nomor batch, dan tanggal kedaluwarsa dicocokkan dengan dokumen.'],
            ['penyimpanan', 'Penyimpanan', 'fa-warehouse', 'Barang disimpan sesuai persyaratan penyimpanannya, termasuk rantai dingin untuk vaksin.'],
            ['persediaan', 'Pengelolaan Persediaan', 'fa-boxes-stacked', 'Stok dicatat dan dipantau, termasuk masa kedaluwarsa setiap barang.'],
            ['persediaan', 'Permintaan Barang', 'fa-file-signature', 'Permintaan dari fasilitas kesehatan diterima dan ditelaah terhadap ketersediaan stok.'],
            ['distribusi', 'Persiapan Distribusi', 'fa-box-open', 'Barang disiapkan, dikemas, dan diperiksa kembali sebelum dikirim.'],
            ['distribusi', 'Distribusi ke Fasilitas Kesehatan', 'fa-truck-medical', 'Barang disalurkan ke Puskesmas dan fasilitas kesehatan lainnya disertai dokumen serah terima.'],
        ];
        foreach ($alur as $i => [$kategori, $judul, $ikon, $ringkasan]) {
            AlurOperasional::create(compact('kategori', 'judul', 'ikon', 'ringkasan') + ['urutan' => $i + 1]);
        }

        Kontak::create([
            'alamat' => 'Jalan Raya Tanjungpinang Tanjung Uban Km.42 Bandar Seri Bentan.',
            'email' => 'bpfak.bintan123@gmail.com',
            'jam_senin_kamis' => '08.00–16.00 WIB',
            'jam_jumat' => '08.00–15.30 WIB',
            'jam_libur' => 'Tutup',
            'peta_lokasi' => 'Bandar Seri Bentan, Bintan, Kepulauan Riau',
        ]);
    }
}
