<?php

namespace App\Http\Controllers\Admin;

use App\Models\RiwayatSejarah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RiwayatController extends CrudController
{
    protected string $model = RiwayatSejarah::class;
    protected string $rute = "riwayat";
    protected string $judul = "Riwayat Sejarah";
    protected array $cari = ["judul", "periode"];
    private const JENIS = ["kepemimpinan" => "Kepemimpinan", "perubahan_nama" => "Perubahan nama"];

    protected function query(): Builder { return RiwayatSejarah::orderBy("jenis")->orderBy("urutan"); }

    protected function columns(): array
    {
        return ["Jenis" => fn ($i) => self::JENIS[$i->jenis], "Periode" => fn ($i) => $i->periode, "Nama" => fn ($i) => $i->judul, "Urutan" => fn ($i) => $i->urutan];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("jenis", "Jenis", "select", ["required", "in:kepemimpinan,perubahan_nama"], self::JENIS),
            $this->field("periode", "Periode / tahun", "text", ["required", "max:100"]),
            $this->field("judul", "Nama pimpinan / nama instansi", "text", ["required", "max:255"]),
            $this->field("keterangan", "Keterangan", "textarea", ["nullable", "max:1000"]),
            $this->field("urutan", "Urutan", "number", ["nullable", "integer", "min:0", "max:9999"]),
        ];
    }
}
