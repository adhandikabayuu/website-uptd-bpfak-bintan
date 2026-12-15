<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Dasar semua formulir admin: definisi kolom, validasi, sanitasi HTML, dan unggahan berkas.
 *
 * Format kolom: [nama, label, tipe, rules, opsi?, bantuan?]
 */
abstract class FormController extends Controller
{
    protected const GAMBAR = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=8000,max_height=8000'];

    protected const PDF = ['nullable', 'file', 'mimes:pdf', 'extensions:pdf', 'max:10240'];

    /** Folder unggahan di public/uploads. */
    protected string $folder = 'umum';

    abstract protected function fields(Model $item): array;

    protected function field(string $name, string $label, string $type = 'text', array $rules = ['nullable'], array $options = [], ?string $help = null): array
    {
        return compact('name', 'label', 'type', 'rules', 'options', 'help');
    }

    /** Validasi lalu simpan data ke model. */
    protected function simpan(Request $request, Model $item): void
    {
        $fields = $this->fields($item);
        $rules = $labels = [];
        foreach ($fields as $f) {
            $rules[$f['name']] = $f['rules'];
            $labels[$f['name']] = $f['label'];
        }
        $valid = $request->validate($rules, [], $labels);

        $data = [];
        $baru = [];
        $usang = [];
        foreach ($fields as $f) {
            $name = $f['name'];
            switch ($f['type']) {
                case 'image':
                case 'pdf':
                    if ($request->hasFile($name)) {
                        $data[$name] = $baru[] = $request->file($name)->store($this->folder, 'uploads');
                        $usang[] = $item->$name;
                    } elseif ($request->boolean('hapus_'.$name) && ! in_array('required', $f['rules'], true)) {
                        $data[$name] = null;
                        $usang[] = $item->$name;
                    }
                    break;
                case 'checkbox':
                    $data[$name] = $request->boolean($name);
                    break;
                case 'richtext':
                    $data[$name] = bersih($valid[$name] ?? null);
                    break;
                case 'number':
                    $data[$name] = (int) ($valid[$name] ?? 0);
                    break;
                default:
                    $data[$name] = $valid[$name] ?? null;
            }
        }

        try {
            $item->fill($this->sebelumSimpan($data, $item))->save();
        } catch (\Throwable $e) {
            Storage::disk('uploads')->delete($baru);
            throw $e;
        }
        Storage::disk('uploads')->delete(array_filter($usang));
    }

    protected function sebelumSimpan(array $data, Model $item): array
    {
        return $data;
    }
}
