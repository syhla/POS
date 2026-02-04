@extends('main')
<nav class="bg-gradient-to-r from-red-600 to-yellow-400 py-4 shadow-lg">
    <div class="w-full flex justify-end pr-8">
        <ul class="flex space-x-8 text-white font-medium items-center">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-md transition-transform duration-300 hover:scale-110 hover:bg-white hover:text-red-600">Dashboard</a>
            </li>
            <li>
                <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-md transition-transform duration-300 hover:scale-110 hover:bg-white hover:text-red-600">Kategori</a>
            </li>
            <li>
                <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-md transition-transform duration-300 hover:scale-110 hover:bg-white hover:text-red-600">Produk</a>
            </li>
            <li>
                <a href="{{ route('laporan') }}" class="px-4 py-2 rounded-md transition-transform duration-300 hover:scale-110 hover:bg-white hover:text-red-600">Laporan</a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-800 hover:bg-red-900 px-4 py-2 rounded-md">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>

@section('content')
<div class="container mx-auto p-8">

    <h1 class="text-6xl font-bold text-center text-red-500 mb-20">{{ $title }}</h1>

    <form method="GET" action="{{ route('laporan') }}" class="flex flex-wrap items-center gap-4 justify-center">

        <!-- Pilih Mode Filter -->
        <select name="filter_type" id="filter_type" class="border p-2 rounded-xl">
            <option value="harian" {{ request('filter_type') == 'harian' ? 'selected' : '' }}>Harian</option>
            <option value="bulanan" {{ request('filter_type') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            <option value="rentang" {{ request('filter_type') == 'rentang' ? 'selected' : '' }}>Rentang Tanggal</option>
        </select>

        <!-- Input Tanggal Harian -->
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" id="tanggal_input" class="border p-2 rounded-xl {{ request('filter_type') != 'harian' ? 'hidden' : '' }}">

        <!-- Input Bulanan -->
        <input type="month" name="bulan" value="{{ request('bulan') }}" id="bulan_input" class="border p-2 rounded-xl {{ request('filter_type') != 'bulanan' ? 'hidden' : '' }}">

        <!-- Input Rentang -->
        <div id="rentang_input" class="flex gap-2 {{ request('filter_type') != 'rentang' ? 'hidden' : '' }}">
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="border p-2 rounded-xl">
            <span>sampai</span>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="border p-2 rounded-xl">
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded-xl">Filter</button>
    </form>

    <!-- Cek jika ada data -->
    @if(count($transactions) > 0)

        <!-- Ringkasan -->
        <div class="bg-green-100 p-4 rounded-xl my-6 text-center">
            <p>Total Transaksi: <span class="font-bold">{{ count($transactions) }}</span></p>
            <p>Total Pemasukan: <span class="font-bold">Rp {{ number_format($transactions->sum('total_price'), 0, ',', '.') }}</span></p>
        </div>

        <!-- Tabel Laporan -->
        <table class="w-full text-lg text-center bg-white shadow-md rounded-xl mt-8">
            <thead class="bg-red-500 text-white">
                <tr>
                    <th class="py-2">ID</th>
                    <th class="py-2">Total</th>
                    <th class="py-2">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                    <tr class="border-t">
                        <td class="py-2">{{ $transaction->transaction_number }}</td>
                        <td class="py-2">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                        <td class="py-2">{{ $transaction->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        <!-- Pesan jika tidak ada data -->
        <p class="text-center text-gray-500 mt-8">Tidak ada data untuk ditampilkan.</p>
    @endif

</div>

<!-- Script toggle filter -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterSelect = document.getElementById('filter_type');
        const tanggalInput = document.getElementById('tanggal_input');
        const bulanInput = document.getElementById('bulan_input');
        const rentangInput = document.getElementById('rentang_input');

        function toggleInputs() {
            const type = filterSelect.value;
            tanggalInput.classList.toggle('hidden', type !== 'harian');
            bulanInput.classList.toggle('hidden', type !== 'bulanan');
            rentangInput.classList.toggle('hidden', type !== 'rentang');
        }

        filterSelect.addEventListener('change', toggleInputs);
        toggleInputs(); // Auto panggil saat load
    });
</script>

@endsection
