<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Makan Mak Cik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        orangeMakCik: '#FF6600',
                        darkBg: '#0F0F0F',
                        cardBg: '#1A1A1A'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-darkBg text-white font-sans antialiased">

    <nav class="flex justify-between items-center px-10 py-6 border-b border-gray-800">
        <div class="flex items-center gap-3">
            <div class="text-orangeMakCik font-bold text-2xl">MAK CIK</div>
        </div>
        <ul class="flex gap-8 text-sm font-semibold">
            <a href="{{ url('/') }}" class="hover:text-orangeMakCik transition">Beranda</a>
            <a href="{{ url('/menu') }}" class="hover:text-orangeMakCik transition">Menu</a>
            <a href="{{ url('/tentang') }}" class="hover:text-orangeMakCik transition">Tentang Kami</a>
            <a href="{{ url('/galeri') }}" class="hover:text-orangeMakCik transition">Galeri</a>
            <a href="#kontak" class="hover:text-orangeMakCik transition">Kontak</a> 
        </ul>
        
        <a href="{{ url('/reservasi') }}" class="border border-orangeMakCik text-white px-5 py-2 rounded-full hover:bg-orangeMakCik transition flex items-center gap-2">
            📅 Reservasi
        </a>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- <footer id="kontak" class="border-t border-gray-800 mt-20 pt-16 pb-8 px-10 text-gray-400">
        <div class="grid grid-cols-3 gap-10 mb-10">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-orangeMakCik font-bold text-xl">MAK CIK</span>
                </div>
                <p class="text-sm">Rumah Makan Mak Cik adalah tempat makan yang menyajikan berbagai macam masakan rumahan khas Indonesia dengan cita rasa yang autentik dan harga yang terjangkau.</p>
            </div>

            <div>
                <h4 class="text-orangeMakCik font-bold mb-4">INFO KONTAK</h4>
                <ul class="text-sm space-y-3">
                    <li class="flex gap-2">📍 Jl. Contoh No. 123, Kota Padang, Sumatera Barat</li>
                    <li class="flex gap-2">📞 +62 812-3456-7890</li>
                    <li class="flex gap-2">🕒 09.00 - 21.00 WIB</li>
                    <li class="flex gap-2">✉️ info@makcik.com</li>
                </ul>
            </div>

            <div>
                <h4 class="text-orangeMakCik font-bold mb-4">TAUTAN CEPAT</h4>
                <ul class="text-sm space-y-2">
                    <li><a href="{{ url('/') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ url('/menu') }}" class="hover:text-white transition">Menu</a></li>
                    <li><a href="{{ url('/tentang') }}" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="{{ url('/galeri') }}" class="hover:text-white transition">Galeri</a></li>
                </ul>
            </div>
        </div>
        <div class="text-center text-sm border-t border-gray-800 pt-6">
            &copy; 2026 Rumah Makan Mak Cik. All Rights Reserved.
        </div>
    </footer> -->

</body>
</html>