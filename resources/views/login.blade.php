@extends('main')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-animated text-gray-900">
    <div class="w-full max-w-md p-6 bg-white/30 backdrop rounded-lg shadow-xl space-y-6">
        <h2 class="text-3xl font-bold text-center text-gray-800">
            Selamat Datang!
        </h2>
        <p class="text-center text-gray-700">Masukkan email dan password untuk melanjutkan</p>

        <form method="POST" action="{{ route('login.post') }}" class="mt-4 space-y-6">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" required 
                    class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 text-black">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" required 
                    class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 text-black">
            </div>
            
            <button type="submit" 
                class="w-full px-4 py-2 text-white bg-gradient-to-r from-red-500 to-orange-500 rounded-lg hover:bg-gradient-to-r hover:from-orange-500 hover:to-red-500 transition-all focus:outline-none focus:ring-2 focus:ring-yellow-400">
                Login
            </button>
        </form>
    </div>
</div>
@endsection
