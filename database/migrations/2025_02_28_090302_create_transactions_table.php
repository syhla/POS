<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // Membuat tabel transactions dengan kolom yang benar
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Menambahkan user_id yang berkaitan dengan tabel users
            $table->string('transaction_number')->unique();
            $table->decimal('total_price', 10, 2);  // Menambahkan total_price
            $table->timestamps();  // Kolom created_at dan updated_at
        });
    }

    public function down()
    {
        // Drop tabel transactions jika migrasi dibatalkan
        Schema::dropIfExists('transactions');
    }
};
