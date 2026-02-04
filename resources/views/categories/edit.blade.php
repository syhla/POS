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
<br>
<div class="container mx-auto p-6 max-w-4xl">
    <h2 class="text-5xl font-bold text-red-500 mb-10">Edit Kategori</h2>

    @if(session('success'))
        <div class="mb-4 text-green-500">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST" class="bg-white shadow-md rounded-lg p-6 mb-16 mt-16">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="name" class="block text-gray-700 text-lg mb-2 font-bold">Nama Kategori</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500" required>
            @error('name')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center space-x-4 justify-end">
            <button type="submit" class="bg-gradient-to-r from-red-600 to-yellow-400 text-white px-6 py-3 rounded-md font-semibold transition duration-300 hover:scale-105 hover:opacity-90">Simpan</button>
            <a href="{{ route('categories.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-md text-center font-semibold transition duration-300 hover:bg-gray-600 hover:scale-105">Batal</a>
        </div>
    </form>
</div>
@endsection
