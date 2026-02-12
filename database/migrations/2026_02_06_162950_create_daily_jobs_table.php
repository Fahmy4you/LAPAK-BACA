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
        Schema::create('daily_jobs', function (Blueprint $table) {
            $table->id('id_daily_job');
            $table->string('job_name');
            $table->date('last_run_at');
            $table->timestamps();

            $table->unique(['job_name', 'last_run_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_jobs');
    }
};
