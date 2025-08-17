<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Memastikan hanya user yang login yang bisa mengakses beranda
    }

    public function index()
    {
        return view('beranda'); // Pastikan ada file resources/views/beranda.blade.php
    }
}
