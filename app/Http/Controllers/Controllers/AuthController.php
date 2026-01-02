<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function logout()
    {
        // Logika logout bisa ditambahkan di sini
        return redirect('/');
    }
}