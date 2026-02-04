@extends('main')
@section('content')
<div class="min-h-screen flex flex-col justify-center items-center bg-white p-10">
    <h1 class="text-6xl font-bold text-red-500 text-center mb-24">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-6 mb-6">
        <!-- Kelola Kategori -->
        <a href="{{ route('categories.index') }}"
            class="block p-8 bg-gradient-to-r from-red-500 to-yellow-400 rounded-3xl shadow-md transform transition-transform duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h2 class="text-3xl font-semibold mb-2 text-white">📂 Kelola Kategori</h2>
            <p class="text-white">Tambah, edit, dan hapus kategori produk.</p>
        </a>

        <!-- Kelola Produk -->
        <a href="{{ route('products.index') }}"
            class="block p-8 bg-gradient-to-r  from-red-500 to-pink-500 rounded-3xl shadow-md transform transition-transform duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h2 class="text-3xl font-semibold mb-2 text-white">📦 Kelola Produk</h2>
            <p class="text-white">Atur data produk dengan mudah.</p>
        </a>

                <!-- Laporan (Tengah) -->
                <a href="{{ route('laporan') }}"
                class="block p-8 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-3xl shadow-md transform transition-transform duration-300 hover:-translate-y-2 hover:shadow-xl mx-auto">
                <h2 class="text-3xl font-semibold mb-2 text-white">📊 Laporan</h2>
                <p class="text-white">Lihat laporan penjualan harian & bulanan.</p>
            </a>
    
    </div>

    <!-- Logout Button -->
    <div class="mt-16 text-center">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="px-10 py-3 bg-gradient-to-r from-red-500 to-orange-500 text-white text-lg rounded-full shadow-md hover:bg-red-600 transition-all duration-300 hover:scale-105">
                🚪 Logout
            </button>
        </form>
    </div>
</div>
@endsection
