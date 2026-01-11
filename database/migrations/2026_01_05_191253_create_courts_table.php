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
    Schema::create('courts', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama Lapangan [cite: 10]
        $table->enum('floor_type', ['Karpet', 'Kayu']); // Jenis Lantai [cite: 10]
        $table->string('photo')->nullable(); // Foto Lapangan [cite: 10]
        $table->integer('price_per_hour'); // Harga dasar [cite: 11]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courts');
    }
};
