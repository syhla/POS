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
<div class="container mx-auto p-8">

    <h1 class="text-6xl font-bold mb-12 text-red-500 text-center">Daftar Transaksi</h1>

    <!-- Button Kembali -->
    <div class="mb-6">
        <a href="{{ route('kasir.dashboard') }}" class="inline-block bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-xl shadow-md transition-all duration-300">
            ⬅ Kembali
        </a>
    </div>

    <!-- Filter Tanggal -->
    <div class="mb-6">
        <form action="{{ route('transactions.index') }}" method="GET" class="flex justify-end">
            <input type="date" name="date" class="px-4 py-2 rounded-xl border" value="{{ request('date') }}">
            <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-xl ml-4">
                Filter
            </button>
        </form>
    </div>

    <!-- Tabel Transaksi -->
    <table class="w-full text-lg text-center bg-white shadow-md rounded-xl">
        <thead class="bg-red-500 text-white">
            <tr>
                <th>No Transaksi</th>
                <th>Total</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $transaction->transaction_number }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                    <td class="px-4 py-2">{{ $transaction->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('transactions.show', $transaction) }}" class="text-blue-500">
                            🔍 Lihat
                        </a>
                        | <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus transaksi ini?')" class="text-red-500">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-4 text-gray-500">
                        Tidak ada transaksi ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $transactions->links() }}
    </div>
</div>

@endsection
