<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlurOperasional extends Model
{
    protected $table = 'alur_operasional';

    protected $guarded = ['id'];

    public const KATEGORI = [
        'penerimaan' => 'Alur Penerimaan',
        'penyimpanan' => 'Penyimpanan',
        'persediaan' => 'Pengelolaan Persediaan',
        'distribusi' => 'Distribusi',
    ];

    public function dokumen() { return $this->belongsTo(Dokumen::class); }
}
