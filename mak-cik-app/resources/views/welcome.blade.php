@extends('layouts.app')

@section('content')
<div class="px-10 py-20 flex flex-col md:flex-row items-center justify-between gap-12">
    
    <div class="w-full md:w-1/2">
        <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-4 text-white">
            SELAMAT DATANG DI <br>
            RUMAH MAKAN <br>
            <span class="text-orangeMakCik">MAK CIK</span>
        </h1>
        <p class="text-gray-400 text-lg mb-8 leading-relaxed pr-0 md:pr-10">
            Nikmati kelezatan masakan rumahan khas Indonesia dengan cita rasa yang autentik dan harga yang bersahabat. Cocok untuk makan bersama keluarga tercinta.
        </p>
        <a href="{{ url('/menu') }}" class="inline-block bg-orangeMakCik text-white font-bold px-8 py-3 rounded-full hover:bg-orange-600 transition duration-300 shadow-[0_0_15px_rgba(234,88,12,0.4)]">
            🍴 Lihat Menu
        </a>
    </div>

    <div class="w-full md:w-1/2 relative">
        <div class="relative w-full max-w-lg mx-auto md:ml-auto overflow-hidden rounded-2xl shadow-2xl border-4 border-gray-800 aspect-[4/3] bg-gray-900">
            
            <div id="hero-slider" class="flex transition-transform duration-700 ease-in-out h-full w-full">
                
                <img src="{{ asset('images/ayam-bakar.jpg') }}" class="w-full h-full object-cover shrink-0" alt="Ayam Bakar Mak Cik">
                
                <img src="{{ asset('images/mie-goreng.jpg') }}" class="w-full h-full object-cover shrink-0" alt="Mie Goreng Spesial">
                
                <img src="{{ asset('images/es-teh.jpg') }}" class="w-full h-full object-cover shrink-0" alt="Minuman Segar">
                
            </div>
            
        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const slider = document.getElementById('hero-slider');
        const totalSlides = slider.children.length;
        let currentIndex = 0;

        // Pastikan hanya bergeser jika fotonya lebih dari 1
        if (totalSlides > 1) {
            setInterval(() => {
                // Tambah index, jika sudah di foto terakhir, kembali ke 0 (foto pertama)
                currentIndex = (currentIndex + 1) % totalSlides;
                
                // Geser posisi elemen (100% dari lebar pembungkusnya)
                slider.style.transform = `translateX(-${currentIndex * 100}%)`;
            }, 3500); // 3500 md = 3.5 detik
        }
    });
</script>
@endsection