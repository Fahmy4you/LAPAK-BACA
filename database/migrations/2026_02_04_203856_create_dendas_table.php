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
        Schema::create('denda', function (Blueprint $table) {
            $table->id('id_denda');
            $table->foreignId('user_id')
                    ->references('id_user')
                    ->on('user')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->foreignId('transaksi_id')
                    ->references('id_transaksi')
                    ->on('transaksi')
                    ->onDelete('cascade')
                    ->onUpdate('cascade')
                    ->nullable();
            $table->foreignId('buku_id')
                    ->references('id_buku')
                    ->on('buku')
                    ->onDelete('cascade')
                    ->onUpdate('cascade')
                    ->nullable();
            $table->tinyInteger('type')->comment('0=Pengembalian Telat,1=Buku Rusak,2=Buku Hilang')->default(0);
            $table->bigInteger('nominal');
            $table->bigInteger('nominal_bayar')->comment('Nominal yang sudah dibayarkan')->default(0);
            $table->integer('total_buku')->default(0)->comment('Untuk Buku Rusak Dan Hilang');
            $table->date('last_denda_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dendas');
    }
};
