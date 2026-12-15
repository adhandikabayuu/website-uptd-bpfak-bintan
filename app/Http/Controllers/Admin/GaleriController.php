<?php

namespace App\Http\Controllers\Admin;

use App\Models\Galeri;
use Illuminate\Database\Eloquent\Model;

class GaleriController extends CrudController
{
    protected string $model = Galeri::class;
    protected string $rute = "galeri";
    protected string $judul = "Galeri Foto";
    protected string $folder = "galeri";

    protected function columns(): array
    {
        return ["Judul" => fn ($i) => $i->judul, "Tanggal" => fn ($i) => $i->tanggal?->format("d/m/Y") ?? "-"];
    }

    protected function fields(Model $item): array
    {
        $gambar = $item->exists ? self::GAMBAR : ["required", ...array_slice(self::GAMBAR, 1)];

        return [
            $this->field("judul", "Judul foto", "text", ["required", "max:200"]),
            $this->field("keterangan", "Keterangan", "textarea", ["nullable", "max:1000"]),
            $this->field("tanggal", "Tanggal", "date", ["nullable", "date"]),
            $this->field("gambar", "Foto", "image", $gambar),
        ];
    }
}
