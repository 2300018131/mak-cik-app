@extends('layouts.app')

@section('content')
<div class="px-10 py-12 min-h-screen">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-bold">Panel Admin - <span class="text-orangeMakCik">Kelola Menu</span></h2>
            <p class="text-gray-400 mt-1">Halaman khusus untuk menambah, mengubah, dan menghapus data menu.</p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ url('/admin/dashboard') }}" class="bg-gray-800 border border-gray-700 text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-700 transition">
                🏠 Dashboard
            </a>

            <a href="{{ url('/admin/reservasi') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-500 transition">
                📋 Lihat Reservasi
            </a>

            <a href="{{ url('/admin/create') }}" class="bg-orangeMakCik text-white px-6 py-2 rounded-lg font-bold hover:bg-orange-600 transition">
                + Tambah Menu Baru
            </a>

            <form action="{{ url('/logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" onclick="return confirm('Yakin ingin keluar?')" class="bg-red-900 border border-red-800 text-red-300 px-6 py-2 rounded-lg font-bold hover:bg-red-800 transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-900 text-green-300 p-4 rounded-lg mb-6 border border-green-800 flex justify-between items-center">
            <span>✅ {{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-cardBg rounded-xl border border-gray-800 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#222] border-b border-gray-700">
                    <th class="p-4 font-semibold text-gray-300">Foto</th>
                    <th class="p-4 font-semibold text-gray-300">Kategori</th>
                    <th class="p-4 font-semibold text-gray-300">Nama Menu</th>
                    <th class="p-4 font-semibold text-gray-300">Harga</th>
                    <th class="p-4 font-semibold text-gray-300 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $item)
                <tr class="border-b border-gray-800 hover:bg-[#2a2a2a] transition">
                    <td class="p-4">
                        @if($item->gambar)
                            <img src="{{ asset('menu_images/' . $item->gambar) }}" class="w-16 h-16 object-cover rounded-lg border border-gray-700">
                        @else
                            <div class="w-16 h-16 bg-gray-800 rounded-lg flex items-center justify-center text-[10px] text-gray-500 text-center px-1">No Image</div>
                        @endif
                    </td>
                    <td class="p-4">
                        @if($item->kategori == 'Makanan')
                            <span class="bg-orange-900 text-orange-300 text-xs px-2 py-1 rounded-md">{{ $item->kategori }}</span>
                        @else
                            <span class="bg-blue-900 text-blue-300 text-xs px-2 py-1 rounded-md">{{ $item->kategori }}</span>
                        @endif
                    </td>
                    <td class="p-4 font-medium">{{ $item->nama }}</td>
                    <td class="p-4 text-orangeMakCik font-bold">{{ $item->harga }}</td>
                    <td class="p-4 flex justify-center gap-2">
                        <a href="{{ url('/admin/edit/' . $item->id) }}" class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1 rounded text-sm transition">Edit</a>
                        <form action="{{ url('/admin/destroy/' . $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus menu {{ $item->nama }}?')" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded text-sm transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection