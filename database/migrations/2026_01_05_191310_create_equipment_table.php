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
    Schema::create('equipments', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama Alat (Raket/Sepatu) [cite: 13, 32]
        $table->integer('price'); // Harga sewa [cite: 13]
        $table->integer('stock'); // Stok tersedia
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
