@extends('main')

@section('content')
<div class="container mx-auto p-10 min-h-screen bg-white">
    <h1 class="text-6xl font-bold mb-24 text-red-500 text-center">Dashboard Kasir</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- Transaksi Baru -->
        <a href="{{ route('transactions.create') }}"
            class="block p-8 bg-gradient-to-r from-pink-500 to-red-500 rounded-3xl shadow-md transform transition-transform duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h2 class="text-3xl font-semibold mb-2 text-white">➕ Transaksi Baru</h2>
            <p class="text-white">Mulai transaksi penjualan baru.</p>
        </a>
    
        <!-- Daftar Transaksi -->
        <a href="{{ route('transactions.index') }}"
            class="block p-8 bg-gradient-to-r from-red-500 to-yellow-400 rounded-3xl shadow-md transform transition-transform duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h2 class="text-3xl font-semibold mb-2 text-white">📄 Daftar Transaksi</h2>
            <p class="text-white">Lihat semua riwayat transaksi.</p>
        </a>
    
    </div>
    
    <!-- Riwayat Transaksi -->
    <div class="mt-16">
        <h2 class="text-4xl font-semibold mb-6 text-red-500">Riwayat Transaksi Terbaru</h2>

        @if ($transactions->isEmpty())
            <p class="text-gray-500">Belum ada transaksi yang tercatat.</p>
        @else
            <div class="overflow-auto rounded-xl shadow-md">
                <table class="w-full text-left rounded-xl">
                    <thead class="bg-red-500 text-white">
                        <tr>
                            <th class="p-4">No. Transaksi</th>
                            <th class="p-4">Total</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                        <tr class="border-b">
                            <td class="p-4 text-gray-800">{{ $transaction->id }}</td>
                            <td class="p-4 text-gray-800">Rp{{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                            <td class="p-4 text-gray-800">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                            <td class="p-4">
                                <a href="{{ route('transactions.show', $transaction->id) }}"
                                    class="text-yellow-600 hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Logout Button -->
    <div class="mt-24 text-center">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="px-10 py-3 bg-red-500 text-white text-lg rounded-full shadow-md hover:bg-red-600 transition-colors duration-300">
                🚪 Logout
            </button>
        </form>
    </div>
</div>
@endsection
