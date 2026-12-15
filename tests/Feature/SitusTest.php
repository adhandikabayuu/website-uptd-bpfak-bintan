<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Galeri;
use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SitusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('uploads');
    }

    private const PUBLIK = ['/', '/profil/sejarah', '/profil/nilai-organisasi', '/profil/visi-misi', '/organisasi/struktur',
        '/organisasi/pembagian-tugas', '/operasional', '/operasional/penerimaan', '/operasional/penyimpanan',
        '/operasional/persediaan', '/operasional/distribusi', '/berita', '/pengumuman', '/dokumen', '/galeri', '/kontak', '/cari?q=vaksin', '/cari?q=%25_'];

    private const CRUD = ['riwayat', 'nilai', 'visi-misi', 'jabatan', 'pegawai', 'tugas', 'alur', 'berita', 'pengumuman', 'dokumen', 'galeri', 'video'];

    private function admin(): User
    {
        return User::firstOrFail();
    }

    public function test_semua_halaman_publik_terbuka(): void
    {
        foreach (self::PUBLIK as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/tidak-ada')->assertNotFound();
        $this->get('/operasional/lain')->assertNotFound();
    }

    public function test_data_resmi_tampil_dan_dokumen_tanpa_file_tidak_bisa_diunduh(): void
    {
        $this->get('/')->assertSee('Tria Handayani, S.Farm., Apt.')->assertSee('Jodi Syahindrawan, S.M.');
        $this->get('/dokumen')->assertSee('File belum tersedia')->assertDontSee('Unduh PDF');
        $this->get('/kontak')->assertSee('Belum tersedia')->assertSee('bpfak.bintan123@gmail.com');
        $this->get('/cari?q=Samsul')->assertSee('Pengadministrasi Perkantoran');
    }

    public function test_tamu_tidak_bisa_masuk_admin(): void
    {
        foreach (['/admin', '/admin/profil', '/admin/kontak', '/admin/pengaturan', '/admin/akun', ...array_map(fn ($r) => "/admin/$r", self::CRUD)] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->post('/admin/berita', [])->assertRedirect(route('login'));
        $this->delete('/admin/pegawai/'.Pegawai::value('id'))->assertRedirect(route('login'));
    }

    public function test_login_dan_logout(): void
    {
        $this->post('/admin/login', ['email' => $this->admin()->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/admin/login', ['email' => $this->admin()->email, 'password' => config('admin.password')])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->post('/admin/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_semua_formulir_admin_terbuka_dan_data_lama_bisa_disimpan(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin')->assertOk();
        $this->get('/admin/akun')->assertOk();
        foreach (['profil', 'kontak', 'pengaturan'] as $r) {
            $this->get("/admin/$r")->assertOk();
        }
        foreach (self::CRUD as $r) {
            $this->get("/admin/$r")->assertOk();
            $this->get("/admin/$r/tambah")->assertOk();
        }
        foreach (['riwayat', 'nilai', 'visi-misi', 'jabatan', 'pegawai', 'alur', 'dokumen'] as $r) {
            $tabel = ['riwayat' => 'riwayat_sejarah', 'nilai' => 'nilai_organisasi', 'visi-misi' => 'visi_misi', 'alur' => 'alur_operasional'][$r] ?? $r;
            $this->get("/admin/$r/".\DB::table($tabel)->min('id').'/ubah')->assertOk();
        }
    }

    public function test_ubah_data_tunggal(): void
    {
        $this->actingAs($this->admin());
        $this->put('/admin/kontak', ['alamat' => 'Alamat Uji', 'telepon' => '0771-000', 'jam_senin_kamis' => 'a', 'jam_jumat' => 'b', 'jam_libur' => 'c'])
            ->assertSessionHasNoErrors()->assertSessionHas('sukses');
        $this->get('/kontak')->assertSee('Alamat Uji')->assertSee('0771-000');

        $this->put('/admin/profil', ['nama' => 'N', 'ringkasan' => 'R', 'sejarah' => '<p>Aman</p><script>alert(1)</script><img src=x onerror=alert(2)>'])->assertSessionHasNoErrors();
        $this->get('/profil/sejarah')->assertSee('Aman')->assertDontSee('alert(1)', false)->assertDontSee('onerror', false);

        $this->put('/admin/pengaturan', ['nama_situs' => 'Situs Uji', 'nama_singkat' => 'SU', 'subjudul' => 'Sub', 'logo' => UploadedFile::fake()->image('logo.png')])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Situs Uji');
    }

    public function test_crud_berita_dengan_gambar(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/berita', [])->assertSessionHasErrors(['judul', 'tanggal', 'isi']);
        $this->post('/admin/berita', ['judul' => 'Uji Berita', 'tanggal' => now()->toDateString(), 'isi' => '<p>Isi</p>', 'terbit' => '1', 'gambar' => UploadedFile::fake()->image('a.jpg')])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.berita.index'));
        $b = Berita::firstOrFail();
        Storage::disk('uploads')->assertExists($b->gambar);
        $this->get('/berita/uji-berita')->assertOk()->assertSee('Isi');
        $this->get('/')->assertSee('Uji Berita');

        $lama = $b->gambar;
        $this->put("/admin/berita/{$b->id}", ['judul' => 'Diubah', 'tanggal' => now()->toDateString(), 'isi' => '<p>x</p>', 'terbit' => '0', 'gambar' => UploadedFile::fake()->image('b.png')])->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing($lama);
        $this->get('/berita/uji-berita')->assertNotFound();

        $baru = $b->fresh()->gambar;
        $this->delete("/admin/berita/{$b->id}")->assertSessionHas('sukses');
        $this->assertDatabaseCount('berita', 0);
        Storage::disk('uploads')->assertMissing($baru);
    }

    public function test_crud_dokumen_pdf_dan_pengumuman(): void
    {
        $this->actingAs($this->admin());
        $d = Dokumen::firstOrFail();
        $data = ['judul' => $d->judul, 'kategori' => 'Peraturan'];
        $this->put("/admin/dokumen/{$d->id}", $data + ['file' => UploadedFile::fake()->createWithContent('jahat.php', '<?php echo 1;')])->assertSessionHasErrors('file');
        $pdf = UploadedFile::fake()->createWithContent('perbup.pdf', "%PDF-1.4\n%%EOF");
        $this->put("/admin/dokumen/{$d->id}", $data + ['file' => $pdf])->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertExists($d->fresh()->file);
        $this->get('/dokumen')->assertSee('Unduh PDF');

        $this->post('/admin/pengumuman', ['judul' => 'Info', 'tanggal' => now()->toDateString(), 'isi' => '<p>a</p>', 'dokumen_id' => $d->id, 'terbit' => '1'])->assertSessionHasNoErrors();
        $this->get('/pengumuman/info')->assertOk()->assertSee('Lampiran');

        $this->put("/admin/dokumen/{$d->id}", $data + ['hapus_file' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($d->fresh()->file);
    }

    public function test_crud_lainnya(): void
    {
        $this->actingAs($this->admin());
        $kasus = [
            'riwayat' => ['riwayat_sejarah', ['jenis' => 'kepemimpinan', 'periode' => 'P', 'judul' => 'J'], 'judul'],
            'nilai' => ['nilai_organisasi', ['huruf' => 'X', 'nama' => 'N', 'deskripsi' => 'D', 'ikon' => 'fa-star'], 'nama'],
            'visi-misi' => ['visi_misi', ['jenis' => 'misi', 'isi' => 'I'], 'isi'],
            'jabatan' => ['jabatan', ['nama' => 'Jabatan Uji', 'pimpinan' => '0'], 'nama'],
            'pegawai' => ['pegawai', ['nama' => 'Orang Uji', 'jabatan_id' => Jabatan::value('id')], 'nama'],
            'tugas' => ['pembagian_tugas', ['jabatan_id' => Jabatan::value('id'), 'judul' => 'T', 'uraian' => '<p>u</p>'], 'judul'],
            'alur' => ['alur_operasional', ['kategori' => 'distribusi', 'judul' => 'Tahap Uji', 'ringkasan' => 'r', 'ikon' => 'fa-box'], 'judul'],
            'video' => ['video', ['judul' => 'V', 'url' => 'https://youtu.be/abcdefghijk'], 'judul'],
            'galeri' => ['galeri', ['judul' => 'Foto Uji'], 'judul'],
        ];
        foreach ($kasus as $rute => [$tabel, $data, $kolom]) {
            $unggah = $rute === 'galeri' ? ['gambar' => UploadedFile::fake()->image('g.jpg')] : [];
            $this->post("/admin/$rute", $data + $unggah)->assertSessionHasNoErrors()->assertRedirect(route("admin.$rute.index"));
            $id = \DB::table($tabel)->max('id');
            $this->get("/admin/$rute/$id/ubah")->assertOk();
            $this->put("/admin/$rute/$id", array_merge($data, [$kolom => 'Baru']))->assertSessionHasNoErrors();
            $this->assertDatabaseHas($tabel, ['id' => $id, $kolom => 'Baru']);
            $this->get('/admin/'.$rute.'?q=Baru')->assertOk();
            $this->get('/')->assertOk();
            $this->get('/galeri')->assertOk();
            $this->delete("/admin/$rute/$id")->assertSessionHas('sukses');
            $this->assertDatabaseMissing($tabel, ['id' => $id]);
        }
        $this->post('/admin/galeri', ['judul' => 'x'])->assertSessionHasErrors('gambar');
        $this->post('/admin/video', ['judul' => 'x', 'url' => 'https://contoh.com/v'])->assertSessionHasErrors('url');
    }

    public function test_hierarki_jabatan_tidak_boleh_melingkar(): void
    {
        $this->actingAs($this->admin());
        [$a, $b] = Jabatan::orderBy('urutan')->take(2)->get();
        $this->put("/admin/jabatan/{$b->id}", ['nama' => $b->nama, 'parent_id' => $a->id])->assertSessionHasNoErrors();
        $this->put("/admin/jabatan/{$a->id}", ['nama' => $a->nama, 'parent_id' => $b->id])->assertSessionHasErrors('parent_id');
        $this->get('/organisasi/struktur')->assertOk()->assertDontSee('menunggu konfirmasi');
    }

    public function test_ganti_kata_sandi(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->put('/admin/akun', ['name' => 'A', 'email' => $u->email, 'password_lama' => 'salah', 'password' => 'SandiBaru123', 'password_confirmation' => 'SandiBaru123'])->assertSessionHasErrors('password_lama');
        $this->put('/admin/akun', ['name' => 'A', 'email' => $u->email, 'password_lama' => config('admin.password'), 'password' => 'SandiBaru123', 'password_confirmation' => 'SandiBaru123'])->assertSessionHasNoErrors();
        $this->assertTrue(\Hash::check('SandiBaru123', $u->fresh()->password));
        $this->get('/admin')->assertOk();
    }
}
