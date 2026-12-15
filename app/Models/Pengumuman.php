<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $guarded = ['id'];

    protected $casts = ['tanggal' => 'date', 'terbit' => 'boolean', 'penting' => 'boolean'];

    public function dokumen() { return $this->belongsTo(Dokumen::class); }

    public function scopeTerbit($q) { return $q->where('terbit', true)->whereDate('tanggal', '<=', now()); }
}
