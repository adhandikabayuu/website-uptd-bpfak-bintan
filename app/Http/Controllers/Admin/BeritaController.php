<?php

namespace App\Http\Controllers\Admin;

use App\Models\Berita;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BeritaController extends CrudController
{
    protected string $model = Berita::class;
    protected string $rute = "berita";
    protected string $judul = "Berita";
    protected string $folder = "berita";

    protected function query(): Builder { return Berita::latest("tanggal")->latest("id"); }

    protected function columns(): array
    {
        return ["Tanggal" => fn ($i) => $i->tanggal->format("d/m/Y"), "Judul" => fn ($i) => $i->judul, "Status" => fn ($i) => $i->terbit ? "Terbit" : "Draf"];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("judul", "Judul", "text", ["required", "max:200"]),
            $this->field("tanggal", "Tanggal terbit", "date", ["required", "date"], help: "Tanggal mendatang akan tampil pada harinya."),
            $this->field("ringkasan", "Ringkasan", "textarea", ["nullable", "max:500"]),
            $this->field("isi", "Isi berita", "richtext", ["required"]),
            $this->field("gambar", "Gambar", "image", self::GAMBAR),
            $this->field("terbit", "Terbitkan", "checkbox", ["nullable", "boolean"]),
        ];
    }

    protected function sebelumSimpan(array $data, Model $item): array
    {
        if (! $item->exists) {
            $data["slug"] = Slug::unik(Berita::class, $data["judul"]);
            $data["user_id"] = auth()->id();
        }
        $data["isi"] ??= "";

        return $data;
    }
}
