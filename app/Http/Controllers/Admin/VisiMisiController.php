<?php

namespace App\Http\Controllers\Admin;

use App\Models\VisiMisi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VisiMisiController extends CrudController
{
    protected string $model = VisiMisi::class;
    protected string $rute = "visi-misi";
    protected string $judul = "Visi, Misi, Motto";
    protected array $cari = ["isi"];

    protected function query(): Builder { return VisiMisi::orderByDesc("jenis")->orderBy("urutan"); }

    protected function columns(): array
    {
        return ["Jenis" => fn ($i) => ucfirst($i->jenis), "Isi" => fn ($i) => Str::limit($i->isi, 110), "Urutan" => fn ($i) => $i->urutan];
    }

    protected function fields(Model $item): array
    {
        return [
            $this->field("jenis", "Jenis", "select", ["required", "in:visi,misi,motto"], ["visi" => "Visi", "misi" => "Misi", "motto" => "Motto"]),
            $this->field("isi", "Isi", "textarea", ["required", "max:2000"]),
            $this->field("urutan", "Urutan", "number", ["nullable", "integer", "min:0", "max:9999"]),
        ];
    }
}
