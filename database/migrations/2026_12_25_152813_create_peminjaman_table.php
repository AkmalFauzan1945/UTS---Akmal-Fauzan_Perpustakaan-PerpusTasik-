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
    Schema::create('peminjaman', function (Blueprint $table) {
        $table->increments('id');
        $table->unsignedInteger('anggota_id');
        $table->unsignedInteger('user_id');
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->enum('status', ['dipinjam', 'dikembalikan'])->default('dipinjam');

        $table->foreign('anggota_id')->references('id')->on('anggota')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
