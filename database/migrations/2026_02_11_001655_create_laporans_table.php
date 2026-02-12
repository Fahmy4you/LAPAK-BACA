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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->foreignId('user_id')
                    ->references('id_user')
                    ->on('user')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->foreignId('buku_id')
                    ->references('id_buku')
                    ->on('buku')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->foreignId('transaksi_id')
                    ->references('id_transaksi')
                    ->on('transaksi')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->tinyInteger('type')->comment('0=Buku Rusak,1=Buku Hilang')->default(0);
            $table->integer('total_buku')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
