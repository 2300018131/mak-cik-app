@extends('layouts.app')

@section('content')
<div class="px-10 py-12 flex justify-center">
    <div class="bg-cardBg p-8 rounded-2xl border border-gray-800 w-full max-w-xl shadow-2xl">
        <h2 class="text-2xl font-bold mb-6">Edit <span class="text-orangeMakCik">Menu</span></h2>

        <form action="{{ url('/admin/update/' . $menu->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-400">Kategori</label>
                <select name="kategori" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-orangeMakCik outline-none">
                    <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-400">Nama Menu</label>
                <input type="text" name="nama" value="{{ $menu->nama }}" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-orangeMakCik outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-400">Foto</label>
                
                @if($menu->gambar)
                    <img id="preview-foto" src="{{ asset('menu_images/' . $menu->gambar) }}" class="w-32 h-32 object-cover rounded-lg mb-3 border border-gray-700 block">
                @else
                    <img id="preview-foto" class="w-32 h-32 object-cover rounded-lg mb-3 border border-gray-700" style="display: none;">
                @endif

                <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage()" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-2 text-gray-400 focus:border-orangeMakCik outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orangeMakCik file:text-white hover:file:bg-orange-600">
                <p class="text-[10px] text-gray-500 mt-1">*Biarkan kosong jika tidak ingin mengganti foto.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-400">Harga</label>
                <input type="text" name="harga" value="{{ $menu->harga }}" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-orangeMakCik outline-none" required>
            </div>

            <div class="flex gap-3 pt-4">
                <a href="{{ url('/admin') }}" class="flex-1 text-center py-2 border border-gray-600 rounded-lg hover:bg-gray-800 transition">Batal</a>
                <button type="submit" class="flex-1 bg-orangeMakCik py-2 rounded-lg font-bold hover:bg-orange-600 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage() {
        const image = document.querySelector('#gambar');
        const imgPreview = document.querySelector('#preview-foto');

        // Memunculkan tag <img> jika sebelumnya disembunyikan
        imgPreview.style.display = 'block';

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            // Mengganti sumber gambar (src) dengan file yang baru dipilih
            imgPreview.src = oFREvent.target.result;
        }
    }
</script>
@endsection