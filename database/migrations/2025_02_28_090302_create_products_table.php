<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Kolom id sebagai primary key dan auto_increment
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // Relasi ke tabel categories
            $table->string('name'); // Nama produk
            $table->decimal('price', 10, 2); // Harga produk dengan presisi dua angka desimal
            $table->integer('stock'); // Jumlah stok produk
            $table->timestamps(); // Menyimpan created_at dan updated_at
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
