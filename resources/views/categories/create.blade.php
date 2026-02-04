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
<div class="container mx-auto p-6">
    <h2 class="text-5xl font-bold text-red-500 mb-10">Tambah Kategori</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xl font-bold text-gray-700">Nama Kategori</label>
            <input type="text" name="name" id="name" class="w-full border border-gray-300 p-2 rounded mt-1" placeholder="Masukkan nama kategori" required>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Simpan
            </button>
                        <a href="{{ route('categories.index') }}" class="text-gray-600 hover:underline">Kembali</a>
        </div>
    </form>
</div>
@endsection
