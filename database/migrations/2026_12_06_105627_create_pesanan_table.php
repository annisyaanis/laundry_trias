<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->string('kode_pesanan', 20)->unique();
            $table->unsignedInteger('id_user');
            $table->dateTime('tgl_pesan');
            $table->dateTime('tgl_selesai')->nullable();
            $table->dateTime('tgl_diambil')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'diambil', 'dibatalkan'])->default('menunggu');
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->text('catatan')->nullable();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};