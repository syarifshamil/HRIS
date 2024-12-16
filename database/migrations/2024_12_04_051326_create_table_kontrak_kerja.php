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
        Schema::create('kontrak_kerja', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pihak_pertama');
            $table->uuid('pihak_kedua');
            $table->string('level');
            $table->string('posisi');
            $table->string('jenis');
            $table->string('departemen');
            $table->date('tanggal_mulai_kerja')->nullable();
            $table->date('tanggal_selesai_kerja')->nullable();
            $table->decimal('gaji',15,2)->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('pihak_pertama')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pihak_kedua')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontrak_kerja');
    }
};
