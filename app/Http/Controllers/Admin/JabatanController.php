<?php

namespace App\Http\Controllers\Admin;

use App\Models\Jabatan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class JabatanController extends CrudController
{
    protected string $model = Jabatan::class;
    protected string $rute = "jabatan";
    protected string $judul = "Struktur Organisasi (Jabatan)";
    protected array $cari = ["nama"];

    protected function query(): Builder { return Jabatan::with("parent", "pegawai")->orderBy("urutan"); }

    protected function columns(): array
    {
        return [
            "Jabatan" => fn ($i) => $i->nama,
            "Atasan" => fn ($i) => $i->parent?->nama ?? "Belum ditentukan",
            "Pegawai" => fn ($i) => $i->pegawai->pluck("nama")->join("; "),
            "Urutan" => fn ($i) => $i->urutan,
        ];
    }

    protected function fields(Model $item): array
    {
        // Atasan tidak boleh diri sendiri atau bawahannya (mencegah lingkaran).
        $terlarang = $item->exists ? [$item->id] : [];
        for ($i = 0; $i < count($terlarang); $i++) {
            array_push($terlarang, ...Jabatan::where("parent_id", $terlarang[$i])->whereNotIn("id", $terlarang)->pluck("id")->all());
        }

        return [
            $this->field("nama", "Nama jabatan", "text", ["required", "max:255", Rule::unique("jabatan", "nama")->ignore($item->id)]),
            $this->field("parent_id", "Atasan langsung", "select", ["nullable", "integer", "exists:jabatan,id", Rule::notIn($terlarang)],
                Jabatan::whereNotIn("id", $terlarang)->orderBy("urutan")->pluck("nama", "id")->all(), "Isi hanya jika hubungan hierarki sudah dikonfirmasi."),
            $this->field("pimpinan", "Jabatan pimpinan (ditampilkan paling atas)", "checkbox", ["nullable", "boolean"]),
            $this->field("urutan", "Urutan", "number", ["nullable", "integer", "min:0", "max:9999"]),
        ];
    }
}
