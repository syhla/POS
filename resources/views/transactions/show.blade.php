@extends('main')
<nav class="bg-gradient-to-r from-red-600 to-yellow-400 py-4 shadow-lg mb-8">
    <div class="w-full flex justify-end pr-8">
        <ul class="flex space-x-8 text-white font-medium items-center">
            <li>
                <a href="{{ route('kasir.dashboard') }}" class="px-4 py-2 rounded-md transition-transform duration-300 hover:scale-110 hover:bg-white hover:text-red-600">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('transactions.create') }}" class="px-4 py-2 rounded-md transition-transform duration-300 hover:scale-110 hover:bg-white hover:text-red-600">
                    Proses Transaksi
                </a>
            </li>
            <li>
                <a href="{{ route('transactions.index') }}" class="px-4 py-2 rounded-md transition-transform duration-300 hover:scale-110 hover:bg-white hover:text-red-600">
                    Daftar Transaksi
                </a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-800 hover:bg-red-900 px-4 py-2 rounded-md">
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>

@section('content')
<div class="container mx-auto p-10">
    <h1 class="text-5xl font-bold mb-12 text-red-500 text-center">Detail Transaksi</h1>

    <div class="bg-white p-8 rounded-lg shadow-md">
        <!-- No Transaksi -->
        <h3 class="text-xl font-semibold mb-4">No Transaksi: {{ $transaction->transaction_number }}</h3>
        
        <!-- Total Harga -->
        <p class="text-lg mb-4">Total: Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
        
        <!-- Tanggal -->
        <p class="text-lg mb-4">Tanggal: {{ $transaction->created_at->format('d M Y') }}</p>

        <!-- Detail Produk -->
        <h4 class="mt-6 text-lg font-semibold">Detail Produk</h4>
        
        <table class="w-full mt-4 text-lg text-center bg-white shadow-md rounded-xl">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">Nama Produk</th>
                    <th class="px-4 py-2">Jumlah</th>
                    <th class="px-4 py-2">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactionDetails as $detail)
                    <tr>
                        <!-- Akses produk melalui relasi -->
                        <td class="px-4 py-2">{{ $detail->product->name }}</td>
                        <td class="px-4 py-2">{{ $detail->quantity }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Tombol Kembali -->
        <div class="mt-6 text-center">
            <a href="{{ url()->previous() }}" class="px-6 py-2 bg-red-700 text-white rounded-md hover:bg-red-600">
                ← Kembali
            </a>
        </div>
    </div>
</div>
@endsection
