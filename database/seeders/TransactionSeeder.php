<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        // Data transaksi contoh
        $userId = 1; // ID user yang sudah ada di UserSeeder (misalnya Admin)
        $transactionNumber = 'TXN' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT); // Membuat nomor transaksi otomatis
        
        // Data produk (harga dan jumlah bisa disesuaikan)
        $productPrice = 10000; // Ganti dengan harga produk yang sesuai
        $quantity = 2; // Jumlah produk yang dibeli

        // Menghitung total harga
        $totalPrice = $productPrice * $quantity;

        // Menambahkan transaksi ke database
        DB::table('transactions')->insert([
            'user_id' => $userId,
            'transaction_number' => $transactionNumber,
            'total_price' => $totalPrice, // Mengisi total_price
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        echo "Data transaksi berhasil disimpan\n";
    }
}
