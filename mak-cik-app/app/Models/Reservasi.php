<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    // Mengizinkan kolom-kolom ini diisi data
    protected $fillable = [
        'nama', 
        'no_hp', 
        'tanggal', 
        'waktu', 
        'jumlah_orang', 
        'catatan'
    ];
}