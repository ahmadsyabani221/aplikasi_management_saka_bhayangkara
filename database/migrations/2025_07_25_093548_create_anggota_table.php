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
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

            // Data pribadi
            $table->string('nama');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('golongan_darah')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->string('ranting')->nullable(); // Contoh: Penjaringan, Koja, dll
            $table->string('jabatan')->nullable();
            $table->string('golongan')->nullable();
            $table->string('agama')->nullable();
            $table->string('riwayat_penyakit')->nullable();

            // Opsional tambahan
            $table->string('no_anggota')->nullable()->unique();
            $table->string('angkatan')->nullable();
            $table->enum('status_keaktifan', ['aktif', 'tidak_aktif'])->default('aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
