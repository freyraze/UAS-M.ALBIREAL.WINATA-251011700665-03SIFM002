<?php

use App\Models\Layanan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            $table->string('warna')->nullable()->after('gambar');
            $table->string('varian')->nullable()->after('warna');
        });

        Schema::create('ulasans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layanan_id')->constrained('layanans')->cascadeOnDelete();
            $table->string('nama', 60);
            $table->unsignedTinyInteger('rating');
            $table->string('komentar', 500);
            $table->timestamps();
        });

        // Isi pilihan warna/varian awal untuk data layanan yang sudah ada
        foreach (Layanan::OPSI_BAWAAN as $kategori => [$warna, $varian]) {
            DB::table('layanans')
                ->where('kategori', $kategori)
                ->whereNull('warna')
                ->update(['warna' => $warna, 'varian' => $varian]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasans');

        Schema::table('layanans', function (Blueprint $table) {
            $table->dropColumn(['warna', 'varian']);
        });
    }
};
