<?php

namespace App\Http\Controllers\Admin;

use App\Models\Dokumen;
use App\Models\Pengumuman;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PengumumanController extends CrudController
{
    protected string $model = Pengumuman::class;
    protected string $rute = "pengumuman";
    protected string $judul = "Pengumuman";

    protected function query(): Builder { return Pengumuman::latest("tanggal")->latest("id"); }

    protected function columns(): array
    {
        return ["Tanggal" => fn ($i) => $i->tanggal->format("d/m/Y"), "Judul" => fn ($i) => $i->judul, "Status" => fn ($i) => ($i->terbit ? "Terbit" : "Draf").($i->penting ? " · Penting" : "")];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("judul", "Judul", "text", ["required", "max:200"]),
            $this->field("tanggal", "Tanggal", "date", ["required", "date"]),
            $this->field("isi", "Isi pengumuman", "richtext", ["required"]),
            $this->field("dokumen_id", "Lampiran dokumen", "select", ["nullable", "exists:dokumen,id"], Dokumen::orderBy("judul")->pluck("judul", "id")->all()),
            $this->field("penting", "Tandai penting", "checkbox", ["nullable", "boolean"]),
            $this->field("terbit", "Terbitkan", "checkbox", ["nullable", "boolean"]),
        ];
    }

    protected function sebelumSimpan(array $data, Model $item): array
    {
        if (! $item->exists) {
            $data["slug"] = Slug::unik(Pengumuman::class, $data["judul"]);
        }
        $data["isi"] ??= "";

        return $data;
    }
}
