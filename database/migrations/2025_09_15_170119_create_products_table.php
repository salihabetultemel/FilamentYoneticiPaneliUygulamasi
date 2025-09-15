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
       Schema::create('products', function (Blueprint $table) {
        $table->id(); // id (primary key)
        $table->string('name'); // ürün adı
        $table->string('slug')->unique(); // SEO dostu slug
        $table->text('description')->nullable(); // açıklama (opsiyonel)
        $table->decimal('price', 8, 2); // fiyat
        $table->integer('stock_quantity')->default(0); // stok adedi
        $table->foreignId('category_id') // kategoriye bağlı
              ->constrained('categories')
              ->cascadeOnDelete(); // kategori silinirse ürünler de silinsin
        $table->boolean('is_featured')->default(false); // öne çıkan ürün mü?
        $table->boolean('is_active')->default(true); // aktif mi?
        $table->timestamps(); // created_at & updated_at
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
