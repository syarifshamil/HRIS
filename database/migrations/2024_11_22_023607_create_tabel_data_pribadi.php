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
        Schema::create('data_pribadi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->string('telepon')->nullable();
            $table->string('nik')->nullable();
            $table->string('no_kk')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('gender')->nullable();
            $table->text('alamat')->nullable();
            $table->text('scan_ktp')->nullable();
            $table->text('scan_ijazah')->nullable();
            $table->text('scan_pas_foto')->nullable();
            $table->text('scan_cv')->nullable();
            $table->text('scan_kk')->nullable();
            $table->text('scan_sertifikat')->nullable();
            $table->text('scan_portofolio')->nullable();
            $table->text('scan_kontrak_kerja')->nullable();
            $table->text('lainnya')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_pribadi');
    }
};
