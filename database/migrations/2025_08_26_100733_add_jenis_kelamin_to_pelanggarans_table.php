<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('pelanggarans', function (Blueprint $table) {
        $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->after('nama_santri');
    });
}

public function down()
{
    Schema::table('pelanggarans', function (Blueprint $table) {
        $table->dropColumn('jenis_kelamin');
    });
}
};
