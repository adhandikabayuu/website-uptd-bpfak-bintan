<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProfilInstansi;
use Illuminate\Database\Eloquent\Model;

class ProfilController extends SingletonController
{
    protected string $model = ProfilInstansi::class;
    protected string $rute = "profil";
    protected string $judul = "Profil Instansi";
    protected string $folder = "profil";

    protected function fields(Model $item): array
    {
        return [
            $this->field("nama", "Nama instansi", "text", ["required", "max:255"]),
            $this->field("ringkasan", "Ringkasan", "textarea", ["required", "max:2000"]),
            $this->field("tentang", "Profil instansi", "richtext"),
            $this->field("sejarah", "Uraian sejarah", "richtext", help: "Daftar pimpinan dan perubahan nama diatur di menu Riwayat Sejarah."),
            $this->field("komitmen", "Komitmen instansi", "richtext"),
            $this->field("dasar_pembentukan", "Dasar pembentukan", "text", ["nullable", "max:255"]),
            $this->field("tipe_kelembagaan", "Tipe kelembagaan", "text", ["nullable", "max:100"]),
            $this->field("gambar", "Foto instansi", "image", self::GAMBAR),
        ];
    }
}
