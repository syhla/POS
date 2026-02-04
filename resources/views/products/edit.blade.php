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

<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-8">
    <h1 class="text-2xl font-bold mb-6 text-center">Edit Produk</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Nama Produk -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input type="text" name="name" id="name" class="mt-1 block w-full p-4 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500" value="{{ old('name', $product->name) }}" placeholder="Masukkan nama produk">
        </div>

        <!-- Harga -->
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">Harga</label>
            <input type="text" name="price" id="price" class="mt-1 block w-full p-4 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500" value="{{ old('price', number_format($product->price, 0, ',', '.')) }}" placeholder="Masukkan harga produk" oninput="formatRibuan(this)">
        </div>

        <!-- Stok -->
        <div>
            <label for="stock" class="block text-sm font-medium text-gray-700">Stok</label>
            <input type="number" name="stock" id="stock" class="mt-1 block w-full p-4 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500" value="{{ old('stock', $product->stock) }}" placeholder="Masukkan stok produk">
        </div>

        <!-- Kategori -->
        <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori</label>
            <select name="category_id" id="category_id" class="mt-1 block w-full p-4 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex justify-end">
            <button type="submit" class="bg-gradient-to-r from-red-600 to-yellow-400 text-white px-8 py-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">Simpan</button>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    function formatRibuan(input) {
        // Hapus semua karakter selain angka
        let value = input.value.replace(/\D/g, '');

        // Tambahkan titik sebagai pemisah ribuan
        let formattedValue = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        // Set value input dengan format ribuan
        input.value = formattedValue;
    }
</script>
@endsection
