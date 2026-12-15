<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

abstract class CrudController extends FormController
{
    /** @var class-string<Model> */
    protected string $model;

    protected string $rute;

    protected string $judul;

    /** Kolom yang dapat dicari pada daftar. */
    protected array $cari = ['judul'];

    /** ['Judul kolom' => fn (Model $item) => teks] */
    abstract protected function columns(): array;

    protected function query(): Builder
    {
        return $this->model::query()->latest('id');
    }

    public function index(Request $request)
    {
        $q = trim($request->string('q')->toString());
        $items = $this->query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                foreach ($this->cari as $kolom) {
                    $w->orWhere($kolom, 'like', "%$q%");
                }
            }))
            ->paginate(15)->withQueryString();

        return view('admin.crud.index', ['items' => $items, 'columns' => $this->columns(), 'rute' => $this->rute, 'judul' => $this->judul, 'q' => $q]);
    }

    public function create()
    {
        return $this->formulir(new $this->model);
    }

    public function store(Request $request)
    {
        $this->simpan($request, new $this->model);

        return redirect()->route("admin.{$this->rute}.index")->with('sukses', "{$this->judul}: data berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        return $this->formulir($this->model::findOrFail($id));
    }

    public function update(Request $request, int $id)
    {
        $this->simpan($request, $this->model::findOrFail($id));

        return redirect()->route("admin.{$this->rute}.index")->with('sukses', "{$this->judul}: perubahan berhasil disimpan.");
    }

    public function destroy(int $id)
    {
        $item = $this->model::findOrFail($id);
        $berkas = collect($this->fields($item))->whereIn('type', ['image', 'pdf'])->map(fn ($f) => $item->{$f['name']})->filter()->all();

        if (! $item->delete()) {
            return back()->with('gagal', 'Data gagal dihapus.');
        }
        Storage::disk('uploads')->delete($berkas);

        return redirect()->route("admin.{$this->rute}.index")->with('sukses', "{$this->judul}: data berhasil dihapus.");
    }

    private function formulir(Model $item)
    {
        return view('admin.crud.form', [
            'item' => $item,
            'fields' => $this->fields($item),
            'judul' => ($item->exists ? 'Ubah ' : 'Tambah ').$this->judul,
            'aksi' => $item->exists ? route("admin.{$this->rute}.update", $item->id) : route("admin.{$this->rute}.store"),
            'kembali' => route("admin.{$this->rute}.index"),
        ]);
    }
}
