<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal'); // tanggal transaksi
            $table->enum('jenis', ['masuk', 'keluar']); // jenis transaksi
            $table->decimal('jumlah', 15, 2); // jumlah uang
            $table->string('keterangan')->nullable(); // opsional
            $table->unsignedBigInteger('user_id')->nullable(); // siapa yang input
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas');
    }
};
