<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hafalan_quran', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nis')->nullable(); // Added NIS
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('kelas');
            $table->string('juz');
            $table->string('nama_surah');
            $table->integer('ayat_dari');
            $table->integer('ayat_ke');
            $table->enum('jenis_setoran', ['Murajaah', 'Ziyadah']); // Menggunakan format yang konsisten
            $table->text('catatan')->nullable(); // Added Catatan
            $table->datetime('tanggal_rekap');  // menyimpan tanggal dan waktu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hafalan_quran');
    }
};
