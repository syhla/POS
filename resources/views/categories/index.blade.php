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
<div class="container mx-auto p-4 max-w-5xl">
    <h2 class="text-6xl font-extrabold text-center text-red-500 mb-14 mt-4">Daftar Kategori</h2>
<br>
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-4 mb-4 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('categories.create') }}" class="inline-block bg-green-600 text-white font-semibold text-lg px-6 py-3 rounded-md mb-6 hover:bg-green-700 transition duration-300">Tambah Kategori</a>

    <div class="mb-20">
        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="bg-gray-400">
                    <th class="border px-4 py-3 text-center text-xl font-bold text-black">ID</th>
                    <th class="border px-4 py-3 text-center text-xl font-bold text-black">Nama</th>
                    <th class="border px-4 py-3 text-center text-xl font-bold text-black">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr class="text-center hover:bg-gray-50">
                    <td class="border px-4 py-2 text-lg text-gray-700">{{ $category->id }}</td>
                    <td class="border px-4 py-2 text-lg text-gray-700">{{ $category->name }}</td>
                    <td class="border px-4 py-2 text-lg text-gray-700">
                        <a href="{{ route('categories.edit', $category->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600 transition duration-300">Edit</a>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin mau hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300 ml-2">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
