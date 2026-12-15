<?php

namespace App\Http\Controllers\Admin;

use App\Models\Video;
use Illuminate\Database\Eloquent\Model;

class VideoController extends CrudController
{
    protected string $model = Video::class;
    protected string $rute = "video";
    protected string $judul = "Video";

    protected function columns(): array
    {
        return ["Judul" => fn ($i) => $i->judul, "Tautan" => fn ($i) => $i->url];
    }

    protected function fields(Model $item): array
    {
        $youtube = function (string $attribute, mixed $value, \Closure $fail) {
            if (! Video::youtubeId(is_string($value) ? $value : null)) {
                $fail("Masukkan tautan video YouTube yang valid.");
            }
        };

        return [
            $this->field("judul", "Judul video", "text", ["required", "max:200"]),
            $this->field("url", "Tautan YouTube", "url", ["required", "max:255", $youtube]),
            $this->field("keterangan", "Keterangan", "textarea", ["nullable", "max:1000"]),
        ];
    }
}
