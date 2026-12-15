<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembagianTugas extends Model
{
    protected $table = 'pembagian_tugas';

    protected $guarded = ['id'];

    public function jabatan() { return $this->belongsTo(Jabatan::class); }
}
