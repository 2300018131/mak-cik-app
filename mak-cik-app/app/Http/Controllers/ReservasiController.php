<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;

class ReservasiController extends Controller
{
    /**
     * Menampilkan halaman formulir reservasi
     */
    public function create()
    {
        return view('reservasi');
    }

    /**
     * Memproses data ke database dan melempar user ke WhatsApp
     */
    public function store(Request $request)
    {
        // 1. Validasi input agar tidak ada data penting yang kosong
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'jumlah_orang' => 'required|integer|min:1',
        ]);

        // 2. Simpan data secara diam-diam ke database MySQL
        Reservasi::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'jumlah_orang' => $request->jumlah_orang,
            'catatan' => $request->catatan,
        ]);

        // 3. Merakit format pesan WhatsApp
        // Format WA wajib tanpa tanda +, spasi, atau strip.
        $noWA = "6282261648368"; 
        
        $pesan = "Halo Mak Cik, saya ingin reservasi meja:\n\n"
               . "- Nama: " . $request->nama . "\n"
               . "- No. HP: " . $request->no_hp . "\n"
               . "- Tanggal: " . $request->tanggal . "\n"
               . "- Waktu: " . $request->waktu . "\n"
               . "- Jumlah: " . $request->jumlah_orang . " Orang\n\n";

        // Tambahkan catatan jika pelanggan mengisinya
        if ($request->catatan) {
            $pesan .= "- Catatan Khusus: " . $request->catatan . "\n\n";
        }

        $pesan .= "Mohon konfirmasinya. Terima kasih!";

        // Encode teks agar aman dan rapi saat masuk ke URL WhatsApp (spasi jadi %20, enter jadi %0A)
        $urlWA = "https://wa.me/" . $noWA . "?text=" . urlencode($pesan);

        // 4. Lemparkan pelanggan langsung ke link WhatsApp tersebut!
        return redirect()->away($urlWA);
    }
}