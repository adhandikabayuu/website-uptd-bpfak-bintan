<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kontak;
use Illuminate\Database\Eloquent\Model;

class KontakController extends SingletonController
{
    protected string $model = Kontak::class;
    protected string $rute = "kontak";
    protected string $judul = "Informasi Kontak";

    protected function fields(Model $item): array
    {
        $url = ["nullable", "url:http,https", "max:255"];

        return [
            $this->field("alamat", "Alamat", "textarea", ["required", "max:500"]),
            $this->field("telepon", "Telepon", "text", ["nullable", "max:50"], help: "Kosongkan jika belum tersedia."),
            $this->field("email", "Email", "email", ["nullable", "email", "max:255"]),
            $this->field("facebook", "Tautan Facebook", "url", $url),
            $this->field("instagram", "Tautan Instagram", "url", $url),
            $this->field("youtube", "Tautan YouTube", "url", $url),
            $this->field("jam_senin_kamis", "Jam layanan Senin–Kamis", "text", ["required", "max:100"]),
            $this->field("jam_jumat", "Jam layanan Jumat", "text", ["required", "max:100"]),
            $this->field("jam_libur", "Sabtu, Minggu, dan hari libur", "text", ["required", "max:100"]),
            $this->field("peta_lokasi", "Kata kunci atau koordinat peta", "text", ["nullable", "max:255"], help: "Contoh koordinat: 1.0000,104.5000 (ambil dari Google Maps)."),
        ];
    }
}
