<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';

    protected $guarded = ['id'];

    protected $casts = ['tanggal' => 'date', 'terbit' => 'boolean'];

    public function penulis() { return $this->belongsTo(User::class, 'user_id'); }

    public function scopeTerbit($q) { return $q->where('terbit', true)->whereDate('tanggal', '<=', now()); }
}
