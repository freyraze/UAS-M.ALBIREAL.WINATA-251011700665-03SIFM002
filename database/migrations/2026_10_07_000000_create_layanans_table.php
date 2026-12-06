<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');        // 1
            $table->string('kategori');            // 2
            $table->text('deskripsi');             // 3
            $table->unsignedInteger('harga');      // 4
            $table->string('durasi');              // 5
            $table->string('gambar');              // 6 (path gambar)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
