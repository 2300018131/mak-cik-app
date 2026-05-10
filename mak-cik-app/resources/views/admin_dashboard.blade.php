@extends('layouts.app')

@section('content')
<div class="px-10 py-12 min-h-screen">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-bold">Dashboard <span class="text-orangeMakCik">Admin</span></h2>
            <p class="text-gray-400 mt-1">Selamat datang kembali! Berikut adalah ringkasan sistem Rumah Makan Mak Cik.</p>
        </div>
        
        <form action="{{ url('/logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" onclick="return confirm('Yakin ingin keluar dari sistem?')" class="bg-red-900 border border-red-800 text-red-300 px-6 py-2 rounded-lg font-bold hover:bg-red-800 transition">
                Keluar Sistem
            </button>
        </form>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-12">
        <div class="bg-cardBg border border-gray-800 p-6 rounded-xl shadow-lg border-l-4 border-l-orangeMakCik">
            <h3 class="text-gray-400 font-semibold mb-1">Total Menu Aktif</h3>
            <p class="text-4xl font-bold text-white">{{ $totalMenu }} <span class="text-lg font-normal text-gray-500">Item</span></p>
        </div>
        
        <div class="bg-cardBg border border-gray-800 p-6 rounded-xl shadow-lg border-l-4 border-l-blue-500">
            <h3 class="text-gray-400 font-semibold mb-1">Total Reservasi Masuk</h3>
            <p class="text-4xl font-bold text-white">{{ $totalReservasi }} <span class="text-lg font-normal text-gray-500">Pesanan</span></p>
        </div>
        
        <div class="bg-cardBg border border-gray-800 p-6 rounded-xl shadow-lg border-l-4 border-l-green-500">
            <h3 class="text-gray-400 font-semibold mb-1">Reservasi Hari Ini</h3>
            <p class="text-4xl font-bold text-white">{{ $reservasiHariIni }} <span class="text-lg font-normal text-gray-500">Pesanan</span></p>
        </div>
    </div>

    <h3 class="text-xl font-bold mb-4 border-b border-gray-800 pb-2">Jalan Pintas</h3>
    <div class="grid grid-cols-2 gap-6">
        <a href="{{ url('/admin') }}" class="bg-cardBg border border-gray-700 hover:border-orangeMakCik transition p-6 rounded-xl flex items-center justify-between group">
            <div>
                <h4 class="text-xl font-bold text-orangeMakCik mb-1">🍔 Kelola Menu Makanan</h4>
                <p class="text-sm text-gray-400">Tambah, ubah harga, atau hapus menu restoran.</p>
            </div>
            <span class="text-3xl text-gray-600 group-hover:text-orangeMakCik group-hover:translate-x-2 transition-all">➔</span>
        </a>

        <a href="{{ url('/admin/reservasi') }}" class="bg-cardBg border border-gray-700 hover:border-blue-500 transition p-6 rounded-xl flex items-center justify-between group">
            <div>
                <h4 class="text-xl font-bold text-blue-500 mb-1">📋 Lihat Data Reservasi</h4>
                <p class="text-sm text-gray-400">Cek daftar pelanggan yang telah memesan meja.</p>
            </div>
            <span class="text-3xl text-gray-600 group-hover:text-blue-500 group-hover:translate-x-2 transition-all">➔</span>
        </a>
    </div>

</div>
@endsection