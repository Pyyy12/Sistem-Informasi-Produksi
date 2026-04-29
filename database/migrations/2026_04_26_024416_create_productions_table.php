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
    Schema::create('productions', function (Blueprint $table) {
        $table->id();
        $table->string('item_code')->unique(); // Kode Barang/Part
        $table->string('item_name');           // Nama Barang
        $table->string('batch_number');        // Nomor Batch Produksi
        $table->integer('quantity');           // Jumlah per Palet/Box
        $table->date('production_date');       // Tanggal Produksi
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};
