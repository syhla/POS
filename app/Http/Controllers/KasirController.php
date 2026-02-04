<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class KasirController extends Controller
{
    public function dashboard()
    {
        // Cek apakah pengguna yang login adalah kasir
        if (auth()->user()->role != 'kasir') {
            return redirect()->route('login')->withErrors('Akses ditolak.');
        }

        // Menampilkan transaksi yang dibuat oleh kasir yang login
        $transactions = Transaction::where('user_id', auth()->id())->latest()->get();

        return view('kasir.dashboard', compact('transactions'));
    }
}
