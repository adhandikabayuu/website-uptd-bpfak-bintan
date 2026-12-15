<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

/** Data yang hanya satu baris (profil, kontak, pengaturan). */
abstract class SingletonController extends FormController
{
    protected string $model;

    protected string $rute;

    protected string $judul;

    public function edit()
    {
        $item = $this->model::firstOrNew();

        return view('admin.crud.form', [
            'item' => $item,
            'fields' => $this->fields($item),
            'judul' => $this->judul,
            'aksi' => route("admin.{$this->rute}.update"),
            'kembali' => null,
            'ubah' => true,
        ]);
    }

    public function update(Request $request)
    {
        $this->simpan($request, $this->model::firstOrNew());

        return redirect()->route("admin.{$this->rute}.edit")->with('sukses', "{$this->judul} berhasil disimpan.");
    }
}
