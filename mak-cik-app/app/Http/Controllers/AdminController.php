<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Reservasi;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalMenu = Menu::count();
        $totalReservasi = Reservasi::count();
        $reservasiHariIni = Reservasi::whereDate('created_at', \Carbon\Carbon::today())->count();

        return view('admin_dashboard', compact('totalMenu', 'totalReservasi', 'reservasiHariIni'));
    }

    public function index()
    {
        $menus = Menu::orderBy('id', 'desc')->get();
        return view('admin', compact('menus'));
    }

    public function create()
    {
        return view('admin_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'nama' => 'required',
            'harga' => 'required',
            'gambar' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . "_" . $file->getClientOriginalName();
            // KODE BARU: Langsung pindahkan ke folder public/menu_images
            $file->move(public_path('menu_images'), $namaGambar);
        }

        Menu::create([
            'kategori' => $request->kategori,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'gambar' => $namaGambar,
        ]);

        return redirect('/admin')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin_edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required',
            'nama' => 'required',
            'harga' => 'required',
            'gambar' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $menu = Menu::findOrFail($id);
        $namaGambar = $menu->gambar;

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari folder public jika ada
            if ($menu->gambar && file_exists(public_path('menu_images/' . $menu->gambar))) {
                unlink(public_path('menu_images/' . $menu->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . "_" . $file->getClientOriginalName();
            // KODE BARU: Langsung pindahkan ke folder public/menu_images
            $file->move(public_path('menu_images'), $namaGambar);
        }

        $menu->update([
            'kategori' => $request->kategori,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'gambar' => $namaGambar,
        ]);

        return redirect('/admin')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Hapus gambar dari folder public
        if ($menu->gambar && file_exists(public_path('menu_images/' . $menu->gambar))) {
            unlink(public_path('menu_images/' . $menu->gambar));
        }

        $menu->delete();

        return redirect('/admin')->with('success', 'Menu berhasil dihapus!');
    }

    public function daftarReservasi()
    {
        $reservasis = Reservasi::orderBy('id', 'desc')->get();
        return view('admin_reservasi', compact('reservasis'));
    }
}