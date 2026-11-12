<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Pastikan ini 'produk' tanpa huruf 's'
        Schema::table('produk', function (Blueprint $table) {
            $table->string('kategori')->default('Umum')->after('nama_produk');
        });
    }

    public function down()
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};