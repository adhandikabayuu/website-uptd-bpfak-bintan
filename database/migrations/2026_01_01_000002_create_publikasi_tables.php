<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->string('kategori', 100)->default('Peraturan');
            $t->string('nomor', 100)->nullable();
            $t->date('tanggal')->nullable();
            $t->text('deskripsi')->nullable();
            $t->string('file')->nullable();
            $t->timestamps();
        });

        Schema::create('alur_operasional', function (Blueprint $t) {
            $t->id();
            $t->enum('kategori', ['penerimaan', 'penyimpanan', 'persediaan', 'distribusi'])->index();
            $t->string('judul');
            $t->text('ringkasan');
            $t->longText('penjelasan')->nullable();
            $t->string('ikon', 60)->default('fa-box');
            $t->string('gambar')->nullable();
            $t->longText('sop')->nullable();
            $t->foreignId('dokumen_id')->nullable()->constrained('dokumen')->nullOnDelete();
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('berita', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('judul');
            $t->string('slug')->unique();
            $t->text('ringkasan')->nullable();
            $t->longText('isi');
            $t->string('gambar')->nullable();
            $t->date('tanggal')->index();
            $t->boolean('terbit')->default(true);
            $t->timestamps();
        });

        Schema::create('pengumuman', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dokumen_id')->nullable()->constrained('dokumen')->nullOnDelete();
            $t->string('judul');
            $t->string('slug')->unique();
            $t->longText('isi');
            $t->date('tanggal')->index();
            $t->boolean('penting')->default(false);
            $t->boolean('terbit')->default(true);
            $t->timestamps();
        });

        Schema::create('galeri', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->text('keterangan')->nullable();
            $t->string('gambar');
            $t->date('tanggal')->nullable();
            $t->timestamps();
        });

        Schema::create('video', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->string('url');
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['video', 'galeri', 'pengumuman', 'berita', 'alur_operasional', 'dokumen'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
