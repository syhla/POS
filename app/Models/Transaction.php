<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['transaction_number', 'user_id', 'total_price'];

    // Relasi ke user yang melakukan transaksi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke detail transaksi
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    // Relasi ke produk melalui tabel pivot
    public function products()
    {
        return $this->belongsToMany(Product::class, 'transaction_details')
                    ->withPivot('quantity', 'subtotal');
    }
}
