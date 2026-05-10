@extends('layouts.app')

@section('content')
<div class="px-10 py-12 flex justify-center">
    <div class="bg-cardBg p-8 rounded-2xl border border-gray-800 w-full max-w-xl">
        <h2 class="text-2xl font-bold mb-6">Tambah <span class="text-orangeMakCik">Menu Baru</span></h2>

        <form action="{{ url('/admin/store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold mb-2">Kategori</label>
                <select name="kategori" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-orangeMakCik outline-none" required>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Nama Menu</label>
                <input type="text" name="nama" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-orangeMakCik outline-none" required placeholder="Contoh: Nasi Goreng Spesial">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Foto Menu (Opsional)</label>
                <input type="file" name="gambar" accept="image/*" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-2 text-gray-400 focus:border-orangeMakCik outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orangeMakCik file:text-white hover:file:bg-orange-600">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, JPEG. Maksimal 2MB.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Harga</label>
                <input type="text" name="harga" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-orangeMakCik outline-none" required placeholder="Contoh: Rp 25.000">
            </div>

            <div class="flex gap-3 pt-4">
                <a href="{{ url('/admin') }}" class="flex-1 text-center py-2 border border-gray-600 rounded-lg hover:bg-gray-800 transition">Batal</a>
                <button type="submit" class="flex-1 bg-orangeMakCik py-2 rounded-lg font-bold hover:bg-orange-600 transition">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>
@endsection