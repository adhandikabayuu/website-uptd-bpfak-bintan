<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pengaturan;
use Illuminate\Database\Eloquent\Model;

class PengaturanController extends SingletonController
{
    protected string $model = Pengaturan::class;
    protected string $rute = "pengaturan";
    protected string $judul = "Pengaturan Website";
    protected string $folder = "situs";

    protected function fields(Model $item): array
    {
        return [
            $this->field("nama_situs", "Nama website / instansi", "text", ["required", "max:255"]),
            $this->field("nama_singkat", "Nama singkat (navbar)", "text", ["required", "max:100"]),
            $this->field("subjudul", "Subjudul beranda", "text", ["required", "max:255"]),
            $this->field("deskripsi_meta", "Deskripsi untuk mesin pencari", "textarea", ["nullable", "max:300"]),
            $this->field("logo", "Logo resmi", "image", self::GAMBAR, help: "PNG latar transparan. Selama kosong dipakai lambang sementara."),
            $this->field("gambar_hero", "Foto utama beranda", "image", self::GAMBAR, help: "Gunakan foto asli UPTD. Selama kosong dipakai ilustrasi."),
            $this->field("teks_footer", "Teks hak cipta footer", "text", ["nullable", "max:255"]),
        ];
    }
}
