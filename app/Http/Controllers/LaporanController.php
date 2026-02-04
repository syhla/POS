<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
class LaporanController extends Controller
{        
    public function index(Request $request)
    {
        $filterType = $request->filter_type;
        $transactions = Transaction::query();
    
        if ($filterType == 'harian' && $request->tanggal) {
            $transactions->whereDate('created_at', $request->tanggal);
        } elseif ($filterType == 'bulanan' && $request->bulan) {
            [$year, $month] = explode('-', $request->bulan);
            $transactions->whereYear('created_at', $year)->whereMonth('created_at', $month);
        } elseif ($filterType == 'rentang' && $request->start_date && $request->end_date) {
            $transactions->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }
    
        $transactions = $transactions->get();
    
        return view('laporan.index', [
            'title' => 'Laporan Transaksi',
            'transactions' => $transactions
        ]);
    }
}