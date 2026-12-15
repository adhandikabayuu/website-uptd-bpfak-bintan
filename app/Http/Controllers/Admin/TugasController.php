<?php

namespace App\Http\Controllers\Admin;

use App\Models\Jabatan;
use App\Models\PembagianTugas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TugasController extends CrudController
{
    protected string $model = PembagianTugas::class;
    protected string $rute = "tugas";
    protected string $judul = "Pembagian Tugas";

    protected function query(): Builder { return PembagianTugas::with("jabatan")->orderBy("jabatan_id")->orderBy("urutan"); }

    protected function columns(): array
    {
        return ["Jabatan" => fn ($i) => $i->jabatan?->nama, "Judul" => fn ($i) => $i->judul, "Urutan" => fn ($i) => $i->urutan];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("jabatan_id", "Jabatan", "select", ["required", "exists:jabatan,id"], Jabatan::orderBy("urutan")->pluck("nama", "id")->all()),
            $this->field("judul", "Judul tugas", "text", ["required", "max:255"]),
            $this->field("uraian", "Uraian tugas", "richtext", ["required"]),
            $this->field("urutan", "Urutan", "number", ["nullable", "integer", "min:0", "max:9999"]),
        ];
    }
}
