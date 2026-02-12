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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('denda_id')
                    ->references('id_denda')
                    ->on('denda')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->string('type');
            $table->string('action');
            $table->integer('nominal');
            $table->tinyInteger('status')
                    ->default(0)
                    ->comment('0=Pending,1=Sukses,2=Gagal,3=Kadaluwarsa,4=Batal,5=Kembali');
            $table->string('kode_pembayaran')->unique();
            $table->timestamps();
            $table->datetime('expired_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
