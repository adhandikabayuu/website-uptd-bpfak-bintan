<?php

namespace App\Http\Controllers\Admin;

use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PegawaiController extends CrudController
{
    protected string $model = Pegawai::class;
    protected string $rute = "pegawai";
    protected string $judul = "Data Pegawai";
    protected string $folder = "pegawai";
    protected array $cari = ["nama"];

    protected function query(): Builder { return Pegawai::with("jabatan")->orderBy("urutan"); }

    protected function columns(): array
    {
        return ["Nama" => fn ($i) => $i->nama, "Jabatan" => fn ($i) => $i->jabatan?->nama ?? "-", "Urutan" => fn ($i) => $i->urutan];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("nama", "Nama lengkap dan gelar", "text", ["required", "max:255"]),
            $this->field("jabatan_id", "Jabatan", "select", ["required", "exists:jabatan,id"], Jabatan::orderBy("urutan")->pluck("nama", "id")->all()),
            $this->field("foto", "Foto", "image", self::GAMBAR),
            $this->field("urutan", "Urutan", "number", ["nullable", "integer", "min:0", "max:9999"]),
        ];
    }
}
