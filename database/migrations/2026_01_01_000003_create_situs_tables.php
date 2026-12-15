<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kontak', function (Blueprint $t) {
            $t->id();
            $t->text('alamat');
            $t->string('telepon', 50)->nullable();
            $t->string('email')->nullable();
            $t->string('facebook')->nullable();
            $t->string('instagram')->nullable();
            $t->string('youtube')->nullable();
            $t->string('jam_senin_kamis', 100)->nullable();
            $t->string('jam_jumat', 100)->nullable();
            $t->string('jam_libur', 100)->nullable();
            $t->string('peta_lokasi')->nullable();
            $t->timestamps();
        });

        Schema::create('pengaturan', function (Blueprint $t) {
            $t->id();
            $t->string('nama_situs');
            $t->string('nama_singkat', 100);
            $t->string('subjudul');
            $t->text('deskripsi_meta')->nullable();
            $t->string('logo')->nullable();
            $t->string('gambar_hero')->nullable();
            $t->string('teks_footer')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('kontak');
    }
};
