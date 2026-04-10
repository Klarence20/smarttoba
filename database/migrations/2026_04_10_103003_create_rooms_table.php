<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('name');     // Tambahkan ini (Nama Kamar) [cite: 69]
        $table->string('location'); // Tambahkan ini (Lokasi) [cite: 70]
        $table->integer('price');    // Tambahkan ini (Harga) [cite: 71]
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
