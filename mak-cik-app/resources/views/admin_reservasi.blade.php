@extends('layouts.app')

@section('content')
<div class="px-10 py-12 min-h-screen">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-bold">Panel Admin - <span class="text-orangeMakCik">Data Reservasi</span></h2>
            <p class="text-gray-400 mt-1">Daftar pelanggan yang telah memesan meja.</p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ url('/admin') }}" class="bg-gray-800 border border-gray-700 text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-700 transition">
                Kembali ke Kelola Menu
            </a>
        </div>
    </div>

    <div class="bg-cardBg rounded-xl border border-gray-800 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#222] border-b border-gray-700">
                    <th class="p-4 font-semibold text-gray-300">Tanggal & Waktu</th>
                    <th class="p-4 font-semibold text-gray-300">Nama Pemesan</th>
                    <th class="p-4 font-semibold text-gray-300">No. WhatsApp</th>
                    <th class="p-4 font-semibold text-gray-300 text-center">Jumlah</th>
                    <th class="p-4 font-semibold text-gray-300">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasis as $item)
                <tr class="border-b border-gray-800 hover:bg-[#2a2a2a] transition">
                    <td class="p-4 text-orangeMakCik font-bold">
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }} <br>
                        <span class="text-gray-400 font-normal text-sm">{{ $item->waktu }} WIB</span>
                    </td>
                    <td class="p-4 font-medium text-white">{{ $item->nama }}</td>
                    <td class="p-4 text-gray-300">{{ $item->no_hp }}</td>
                    <td class="p-4 text-center text-white font-bold">{{ $item->jumlah_orang }} Org</td>
                    <td class="p-4 text-sm text-gray-400 italic">{{ $item->catatan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500">Belum ada data reservasi yang masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection