<?php

namespace App\Http\Controllers\Admin;

use App\Models\NilaiOrganisasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NilaiController extends CrudController
{
    protected string $model = NilaiOrganisasi::class;
    protected string $rute = "nilai";
    protected string $judul = "Nilai Organisasi";
    protected array $cari = ["nama", "deskripsi"];

    protected function query(): Builder { return NilaiOrganisasi::orderBy("urutan"); }

    protected function columns(): array
    {
        return ["Huruf" => fn ($i) => $i->huruf, "Nama" => fn ($i) => $i->nama, "Urutan" => fn ($i) => $i->urutan];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("huruf", "Huruf", "text", ["required", "max:2"]),
            $this->field("nama", "Nama nilai", "text", ["required", "max:100"]),
            $this->field("deskripsi", "Deskripsi", "textarea", ["required", "max:1000"]),
            $this->field("ikon", "Ikon Font Awesome", "text", ["required", "max:60", "regex:/^fa-[a-z0-9-]+$/"], help: "Contoh: fa-heart. Daftar ikon: fontawesome.com/icons"),
            $this->field("urutan", "Urutan", "number", ["nullable", "integer", "min:0", "max:9999"]),
        ];
    }
}
