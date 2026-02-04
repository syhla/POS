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
    <h1 class="text-5xl font-bold mb-12 text-red-500 text-center">Edit Transaksi</h1>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="bg-white p-8 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold">No Transaksi: {{ $transaction->transaction_number }}</h3>
            <p>Total: Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>

            <!-- Form input untuk edit transaksi -->
            <div class="mb-4">
                <label for="total" class="block text-lg">Total Baru</label>
                <input type="number" id="total" name="total" value="{{ old('total', $transaction->total) }}" class="w-full p-3 rounded-xl text-gray-800 shadow-inner focus:ring-2 focus:ring-yellow-400 focus:outline-none">
            </div>

            <div class="text-center">
                <button type="submit" class="px-8 py-3 bg-yellow-500 text-white rounded-full shadow-md hover:bg-yellow-600 transition-colors duration-300">
                    📝 Update Transaksi
                </button>
            </div>
        </div>
    </form>

    <!-- Form untuk hapus transaksi -->
    <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <button onclick="return confirm('Yakin hapus transaksi ini?')" class="text-red-500">🗑️ Hapus</button>
    </form>
    

    <div class="mt-8 text-center">
        <a href="{{ route('transactions.show', $transaction->id) }}" class="px-8 py-3 bg-red-500 text-white rounded-full shadow-md hover:bg-red-600 transition-colors duration-300">
            ← Kembali ke Detail Transaksi
        </a>
    </div>
</div>
@endsection
