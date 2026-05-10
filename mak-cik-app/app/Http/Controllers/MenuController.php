<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        // Memisahkan data berdasarkan isi kolom 'kategori'
        $makanan = Menu::where('kategori', 'Makanan')->get();
        $minuman = Menu::where('kategori', 'Minuman')->get();

        // Mengirim kedua variabel tersebut ke tampilan
        return view('menu', compact('makanan', 'minuman'));
    }
}