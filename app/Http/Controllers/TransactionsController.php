<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class TransactionsController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::query();

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $transactionNumber = $this->generateUniqueTransactionNumber();

            $transaction = Transaction::create([
                'transaction_number' => $transactionNumber,
                'user_id' => auth()->id(),
                'total_price' => 0,
                'status' => 'pending', // tambah status default
            ]);

            $totalPrice = 0;

            foreach ($request->products as $productId => $productData) {
                $quantity = $productData['quantity'];
                if ($quantity > 0) {
                    $product = Product::findOrFail($productId);
                    $subtotal = $product->price * $quantity;

                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ]);

                    $totalPrice += $subtotal;
                }
            }

            $transaction->update(['total_price' => $totalPrice]);

            DB::commit();
            return redirect()->route('kasir.dashboard')->with('success', 'Transaksi berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat transaksi: ' . $e->getMessage());
        }
    }

    public function show(Transaction $transaction)
    {
        $transactionDetails = $transaction->transactionDetails()->with('product')->get();
        return view('transactions.show', compact('transaction', 'transactionDetails'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'products' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $total = 0;

            $transaction->transactionDetails()->delete();

            foreach ($request->products as $productId => $productData) {
                $quantity = $productData['quantity'];
                if ($quantity > 0) {
                    $product = Product::findOrFail($productId);
                    $subtotal = $product->price * $quantity;
                    $total += $subtotal;

                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ]);
                }
            }

            $transaction->update(['total_price' => $total]);

            DB::commit();
            return redirect()->route('transactions.show', $transaction->id)->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui transaksi: ' . $e->getMessage());
        }
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('kasir.dashboard')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function generateUniqueTransactionNumber()
    {
        do {
            $lastTransaction = Transaction::orderBy('id', 'desc')->first();
            $lastNumber = $lastTransaction ? intval(substr($lastTransaction->transaction_number, 4)) : 0;
            $newNumber = $lastNumber + 1;
            $transactionNumber = 'TRX-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        } while (Transaction::where('transaction_number', $transactionNumber)->exists());

        return $transactionNumber;
    }
}
