<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Controller AdminController
    public function index()
    {
        return view('admin.dashboard');
    }
}
