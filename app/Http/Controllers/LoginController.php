<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
// app/Http/Controllers/Auth/LoginController.php

use Illuminate\Support\Facades\Auth;

public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    // Validasi login
    if (Auth::attempt($credentials)) {
        // Cek role pengguna
        if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->role == 'kasir') {
            return redirect()->route('kasir.dashboard');
        }
    }

    // Jika login gagal
    return redirect()->back()->with('error', 'Email atau Password salah');
}
}
