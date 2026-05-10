@extends('layouts.app')

@section('content')
<div class="px-10 py-12 flex justify-center min-h-screen items-start mt-10">
    <div class="bg-cardBg p-10 rounded-2xl border border-gray-800 w-full max-w-2xl shadow-2xl">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold">Reservasi <span class="text-orangeMakCik">Meja</span></h2>
            <p class="text-gray-400 mt-2">Pesan tempat Anda sekarang dan nikmati hidangan terbaik kami</p>
        </div>

        @if(session('success'))
            <div class="bg-green-900 text-green-300 p-4 rounded-lg mb-6 border border-green-800 text-center font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/reservasi/store') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orangeMakCik outline-none" required placeholder="Contoh: Budi Santoso">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-2">Nomor WhatsApp</label>
                    <input type="number" name="no_hp" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orangeMakCik outline-none" required placeholder="0812xxxxxx">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold mb-2">Tanggal</label>
                    <input type="date" name="tanggal" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orangeMakCik outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-2">Waktu</label>
                    <input type="time" name="waktu" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orangeMakCik outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-2">Jumlah Orang</label>
                    <input type="number" name="jumlah_orang" min="1" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orangeMakCik outline-none" required placeholder="Misal: 4">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Catatan Khusus (Opsional)</label>
                <textarea name="catatan" rows="3" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orangeMakCik outline-none" placeholder="Misal: Minta meja dekat jendela atau ada yang ulang tahun..."></textarea>
            </div>

            <button type="submit" class="w-full bg-orangeMakCik py-3 rounded-lg font-bold hover:bg-orange-600 transition mt-4 text-lg">
                Kirim Pesanan Meja
            </button>
        </form>
    </div>
</div>
@endsection