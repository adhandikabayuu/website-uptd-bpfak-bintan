<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';

    protected $guarded = ['id'];

    protected $casts = ['pimpinan' => 'boolean'];

    public function parent() { return $this->belongsTo(self::class, 'parent_id'); }

    public function children() { return $this->hasMany(self::class, 'parent_id')->orderBy('urutan'); }

    public function pegawai() { return $this->hasMany(Pegawai::class)->orderBy('urutan'); }

    public function tugas() { return $this->hasMany(PembagianTugas::class)->orderBy('urutan'); }
}
