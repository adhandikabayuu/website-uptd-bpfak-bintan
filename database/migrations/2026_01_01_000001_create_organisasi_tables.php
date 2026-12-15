<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profil_instansi', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->text('ringkasan');
            $t->longText('tentang')->nullable();
            $t->longText('sejarah')->nullable();
            $t->longText('komitmen')->nullable();
            $t->string('dasar_pembentukan')->nullable();
            $t->string('tipe_kelembagaan')->nullable();
            $t->string('gambar')->nullable();
            $t->timestamps();
        });

        Schema::create('riwayat_sejarah', function (Blueprint $t) {
            $t->id();
            $t->enum('jenis', ['kepemimpinan', 'perubahan_nama']);
            $t->string('periode', 100);
            $t->string('judul');
            $t->text('keterangan')->nullable();
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('nilai_organisasi', function (Blueprint $t) {
            $t->id();
            $t->string('huruf', 2);
            $t->string('nama', 100);
            $t->text('deskripsi');
            $t->string('ikon', 60)->default('fa-star');
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('visi_misi', function (Blueprint $t) {
            $t->id();
            $t->enum('jenis', ['visi', 'misi', 'motto'])->index();
            $t->text('isi');
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('jabatan', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
            $t->foreignId('parent_id')->nullable()->constrained('jabatan')->nullOnDelete();
            $t->boolean('pimpinan')->default(false);
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('pegawai', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->foreignId('jabatan_id')->nullable()->constrained('jabatan')->nullOnDelete();
            $t->string('foto')->nullable();
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('pembagian_tugas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('jabatan_id')->constrained('jabatan')->cascadeOnDelete();
            $t->string('judul');
            $t->longText('uraian');
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['pembagian_tugas', 'pegawai', 'jabatan', 'visi_misi', 'nilai_organisasi', 'riwayat_sejarah', 'profil_instansi'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
