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
<div class="container m-auto p-8 min-h-screen bg-white">
    <h1 class="text-6xl font-bold mb-16 text-center text-red-500">Daftar Produk</h1>

    <div class="text-right mb-6">
        <form action="{{ route('products.index') }}" method="GET" class="flex items-center justify-end space-x-4">
            <select name="category_id" class="px-4 py-2 rounded-md border border-gray-300">
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-6 py-3 bg-yellow-400 text-gray-800 font-bold rounded-full shadow hover:bg-yellow-500 transition">
                Cari
            </button>
        </form>
    </div>
    
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl">
            {{ session('success') }}
        </div>
    @endif
<br>
    <div class="text-right mb-6">
        <a href="{{ route('products.create') }}" class="px-6 py-3 bg-yellow-400 text-gray-800 font-bold rounded-full shadow hover:bg-yellow-500 transition">
            ➕ Tambah Produk
        </a>
    </div>

    <br>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($products as $product)
            <div class="p-6 bg-gradient-to-r from-red-500 to-pink-500 rounded-3xl shadow-lg text-white">
                <h2 class="text-3xl font-bold mb-2">{{ $product->name }}</h2>
                <p class="text-lg mb-1">Kategori: <span class="font-semibold">{{ $product->category->name }}</span></p>
                <p class="text-lg mb-1">Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="text-lg mb-4">Stok: {{ $product->stock }}</p>

                <div class="flex space-x-4">
                    <!-- Edit Button -->
                    <a href="{{ route('products.edit', $product->id) }}" class="px-6 py-5 bg-yellow-400 text-gray-800 font-bold rounded-lg shadow hover:bg-yellow-500 transition w-full text-center">
                        Edit
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus produk ini?')" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-3 bg-red-600 text-white font-bold rounded-lg shadow hover:bg-red-700 transition w-full text-center">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
