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
<div class="container mx-auto p-8 min-h-screen bg-white">
    <h1 class="text-6xl font-bold mb-24 text-red-500 text-center">Transaksi Baru</h1>
    <form action="{{ route('transactions.store') }}" method="POST" class="space-y-8" id="transactionForm">
        @csrf
<!-- Tombol Aksi -->
<div class="text-center mt-10 flex justify-center gap-6">
    <!-- Tombol Batal -->
    <a href="{{ route('kasir.dashboard') }}"
        class="px-10 py-3 bg-gray-300 text-gray-800 text-2xl font-bold rounded-full shadow-md hover:bg-gray-400 transition-colors duration-300">
        ❌ Batal
    </a>

    <!-- Tombol Submit -->
    <button type="submit"
        class="px-10 py-3 bg-yellow-400 text-gray-800 text-2xl font-bold rounded-full shadow-md hover:bg-yellow-500 transition-colors duration-300">
        ✅ Proses Transaksi
    </button>
</div>

        <!-- Total Semua -->
        <div class="mt-10 p-6 bg-gradient-to-r from-yellow-400 to-red-500 rounded-3xl shadow-md text-center">
            <p class="text-3xl font-bold text-white">Total Belanja: Rp <span id="grand-total">0</span></p>
        </div>

        <!-- Pencarian Produk -->
        <div class="mb-6">
            <label for="search_product" class="block text-2xl font-semibold text-gray-800 mb-4">Cari Produk</label>
            <input type="text" id="search_product" placeholder="Cari produk..."
                class="w-full p-3 rounded-xl text-gray-800 text-lg shadow-inner bg-gray-100">
        </div>

        <!-- Produk -->
        <div id="product-list" class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($products as $product)
                <div class="product-item p-6 bg-gradient-to-r from-red-500 to-pink-500 rounded-3xl shadow-md"
                    data-name="{{ strtolower($product->name) }}">
                    <label class="block text-2xl font-semibold text-white mb-4">
                        {{ $product->name }}
                    </label>
                    <p class="text-lg text-white mb-4">Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    <input type="number" name="products[{{ $product->id }}][quantity]" min="0" placeholder="Jumlah"
                        class="product-quantity w-full p-3 rounded-xl text-gray-800 text-lg shadow-inner">

                    <p id="total-{{ $product->id }}" class="mt-2 text-white">Total: Rp 0</p>
                </div>
            @endforeach
        </div>

    </form>
</div>

<script>
    const productPrices = @json($products->pluck('price', 'id'));

    function updateTotal() {
        let grandTotal = 0;

        document.querySelectorAll('.product-quantity').forEach(input => {
            const productId = input.name.match(/\[(\d+)\]/)[1];
            const quantity = parseInt(input.value) || 0;
            const price = productPrices[productId];
            const total = price * quantity;

            document.getElementById(`total-${productId}`).textContent = `Total: Rp ${total.toLocaleString()}`;
            grandTotal += total;
        });

        document.getElementById('grand-total').textContent = grandTotal.toLocaleString();
    }

    document.querySelectorAll('.product-quantity').forEach(input => {
        input.addEventListener('input', updateTotal);
    });

    document.getElementById('search_product').addEventListener('input', function() {
        const searchQuery = this.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(item => {
            const productName = item.getAttribute('data-name');
            item.style.display = productName.includes(searchQuery) ? 'block' : 'none';
        });
    });
</script>
@endsection
