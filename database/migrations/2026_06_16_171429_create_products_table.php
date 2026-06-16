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
    Schema::create('products', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        // Ürün silindiğinde veya kategori silindiğinde ne olacağını foreignId ile bağlıyoruz
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 8, 2); // 999999.99 şeklinde fiyat tutar
        $table->integer('stock')->default(0); // Stok miktarı
        $table->string('image')->nullable(); // Ürün görseli yolu
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
