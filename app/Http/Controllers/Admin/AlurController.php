<?php

namespace App\Http\Controllers\Admin;

use App\Models\AlurOperasional;
use App\Models\Dokumen;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AlurController extends CrudController
{
    protected string $model = AlurOperasional::class;
    protected string $rute = "alur";
    protected string $judul = "Alur Operasional";
    protected string $folder = "alur";

    protected function query(): Builder { return AlurOperasional::orderBy("urutan"); }

    protected function columns(): array
    {
        return [
            "Urutan" => fn ($i) => $i->urutan,
            "Tahap" => fn ($i) => $i->judul,
            "Kelompok" => fn ($i) => AlurOperasional::KATEGORI[$i->kategori],
            "SOP" => fn ($i) => $i->sop || $i->dokumen_id ? "Terisi" : "Belum ada",
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("kategori", "Kelompok menu", "select", ["required", "in:".implode(",", array_keys(AlurOperasional::KATEGORI))], AlurOperasional::KATEGORI),
            $this->field("judul", "Nama tahap", "text", ["required", "max:255"]),
            $this->field("ringkasan", "Ringkasan", "textarea", ["required", "max:1000"]),
            $this->field("penjelasan", "Penjelasan lengkap", "richtext"),
            $this->field("ikon", "Ikon Font Awesome", "text", ["required", "max:60", "regex:/^fa-[a-z0-9-]+$/"]),
            $this->field("gambar", "Ilustrasi / foto tahap", "image", self::GAMBAR),
            $this->field("sop", "Isi SOP resmi", "richtext", help: "Isi HANYA dengan SOP yang sudah disahkan."),
            $this->field("dokumen_id", "Dokumen SOP (PDF)", "select", ["nullable", "exists:dokumen,id"], Dokumen::orderBy("judul")->pluck("judul", "id")->all(), "Unggah dahulu di menu Dokumen."),
            $this->field("urutan", "Urutan", "number", ["nullable", "integer", "min:0", "max:9999"]),
        ];
    }
}
