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
    Schema::create('detail_peminjaman', function (Blueprint $table) {
        $table->increments('id');
        $table->unsignedInteger('peminjaman_id');
        $table->unsignedInteger('buku_id');
        $table->integer('jumlah');

        $table->foreign('peminjaman_id')->references('id')->on('peminjaman')->onDelete('cascade');
        $table->foreign('buku_id')->references('id')->on('buku')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};
