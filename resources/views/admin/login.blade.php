<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal Admin - Kampung Sumbaralam</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS v4 via CDN for high compatibility -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .bg-login {
            background-image: linear-gradient(to bottom, rgba(237, 244, 237, 0.8), rgba(244, 248, 244, 0.9)), url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
        .glass {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.35);
        }
    </style>
</head>
<body class="bg-login min-h-screen flex flex-col justify-center items-center px-4 selection:bg-emerald-200">

    <div class="w-full max-w-md animate-fade-in">
        <!-- Logo Header -->
        <div class="flex flex-col items-center mb-8 text-center">
            <div class="bg-emerald-600 text-white p-4 rounded-3xl shadow-xl shadow-emerald-500/20 hover:scale-105 transition-all duration-300">
                <i class="fa-solid fa-user-shield text-2xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-emerald-900 mt-4 leading-tight">Portal Admin</h1>
            <p class="text-emerald-700 text-sm font-semibold tracking-wide uppercase mt-1">Ulasan Kampung Sumbaralam</p>
        </div>

        <!-- Form Card -->
        <div class="glass p-8 sm:p-10 rounded-3xl shadow-2xl border border-emerald-50/50">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Selamat Datang Kembali</h2>
            <p class="text-xs text-gray-500 mb-6 font-medium">Gunakan kredensial admin Anda untuk mengakses sistem dashboard analitik ulasan tamu resort.</p>

            @if($errors->any())
                <div class="bg-red-50 border border-red-100 text-red-800 px-4 py-3 rounded-2xl mb-6 flex items-start space-x-3 text-xs">
                    <i class="fa-solid fa-circle-exclamation text-red-600 text-base mt-0.5"></i>
                    <div>
                        <ul class="list-disc pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="block text-xs font-bold text-emerald-900 uppercase tracking-wide mb-1.5">Alamat Email</label>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-envelope absolute left-4 text-emerald-600 text-sm"></i>
                        <input type="email" name="email" id="email" required placeholder="admin@admin.com" value="{{ old('email') }}"
                            class="w-full bg-white/80 border border-emerald-100 rounded-xl pl-11 pr-4 py-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition duration-200 shadow-sm">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-emerald-900 uppercase tracking-wide mb-1.5">Kata Sandi</label>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock absolute left-4 text-emerald-600 text-sm"></i>
                        <input type="password" name="password" id="password" required placeholder="••••••••"
                            class="w-full bg-white/80 border border-emerald-100 rounded-xl pl-11 pr-4 py-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition duration-200 shadow-sm">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center space-x-2 text-xs font-medium text-gray-600 select-none cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 accent-emerald-600 rounded border-gray-300">
                        <span>Ingat Perangkat Ini</span>
                    </label>
                    <a href="{{ route('landing') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-500 transition">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Beranda
                    </a>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3.5 rounded-xl transition duration-300 transform hover:scale-102 hover:shadow-lg hover:shadow-emerald-500/20 flex justify-center items-center space-x-2 cursor-pointer mt-4">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-gray-500 mt-8 font-medium">&copy; 2026 Ulasan Kampung Sumbaralam. Hak Cipta Dilindungi.</p>
    </div>

</body>
</html>
