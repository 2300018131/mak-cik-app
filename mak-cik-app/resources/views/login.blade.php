<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Mak Cik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { orangeMakCik: '#FF6600', darkBg: '#0F0F0F', cardBg: '#1A1A1A' } } }
        }
    </script>
</head>
<body class="bg-darkBg text-white flex justify-center items-center h-screen">

    <div class="bg-cardBg p-10 rounded-2xl border border-gray-800 w-full max-w-md shadow-2xl">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold">Login <span class="text-orangeMakCik">Admin</span></h2>
            <p class="text-gray-400 mt-2">Masuk untuk mengelola menu restoran</p>
        </div>

        @if(session('error'))
            <div class="bg-red-900 text-red-300 p-3 rounded-lg mb-5 text-sm border border-red-800 text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-2">Email</label>
                <input type="email" name="email" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orangeMakCik outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Password</label>
                <input type="password" name="password" class="w-full bg-darkBg border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orangeMakCik outline-none" required>
            </div>
            <button type="submit" class="w-full bg-orangeMakCik py-3 rounded-lg font-bold hover:bg-orange-600 transition mt-4">
                Masuk ke Panel
            </button>
        </form>
    </div>

</body>
</html>