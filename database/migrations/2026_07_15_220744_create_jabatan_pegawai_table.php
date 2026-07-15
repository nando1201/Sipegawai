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
        Schema::create('jabatan_pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('pegawai_nip');
            $table->string('jabatan_kode');
            $table->date('tanggal_mulai');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();

            $table->foreign('pegawai_nip')->references('nip')->on('pegawais')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('jabatan_kode')->references('kode_jabatan')->on('jabatans')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jabatan_pegawai');
    }
};
