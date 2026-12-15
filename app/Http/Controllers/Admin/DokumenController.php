<?php

namespace App\Http\Controllers\Admin;

use App\Models\Dokumen;
use Illuminate\Database\Eloquent\Model;

class DokumenController extends CrudController
{
    protected string $model = Dokumen::class;
    protected string $rute = "dokumen";
    protected string $judul = "Dokumen PDF";
    protected string $folder = "dokumen";
    protected array $cari = ["judul", "nomor", "kategori"];

    protected function columns(): array
    {
        return ["Judul" => fn ($i) => $i->judul, "Kategori" => fn ($i) => $i->kategori, "File" => fn ($i) => $i->file ? "Tersedia" : "Belum diunggah"];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("judul", "Judul dokumen", "text", ["required", "max:255"]),
            $this->field("kategori", "Kategori", "text", ["required", "max:100"], help: "Contoh: Peraturan, SOP, Laporan."),
            $this->field("nomor", "Nomor", "text", ["nullable", "max:100"]),
            $this->field("tanggal", "Tanggal", "date", ["nullable", "date"]),
            $this->field("deskripsi", "Deskripsi", "textarea", ["nullable", "max:1000"]),
            $this->field("file", "File PDF", "pdf", self::PDF, help: "Maksimal 10 MB."),
        ];
    }
}
