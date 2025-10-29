<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pelanggarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_santri');
            $table->string('jenis_pelanggaran');
            $table->datetime('tanggal');
            $table->string('jenis_hukuman');
            $table->integer('point');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelanggarans');
    }
};