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
    Schema::create('product_photos', function (Blueprint $table) {
        $table->id();
        // foreign key yang terhubung ke tabel products
        $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); 
        $table->string('foto_path'); // menyimpan nama/lokasi file gambar
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_photos');
    }
};
