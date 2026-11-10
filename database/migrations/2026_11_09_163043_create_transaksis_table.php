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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi'); // Primary Key
            $table->dateTime('tanggal');
            $table->decimal('total', 10, 2); // Total sebelum diskon & pajak
            $table->decimal('diskon', 10, 2); 
            $table->decimal('pajak', 10, 2); // Nilai pajak 10%
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
