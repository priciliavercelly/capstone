<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function layananPembayaran()
    {
        return view('statistik.layanan-pembayaran');
    }
    
    public function produkTerpopuler()
    {
        return view('statistik.produk-terpopuler');
    }
    
    public function deliveryTerpopuler()
    {
        return view('statistik.delivery-terpopuler');
    }
}