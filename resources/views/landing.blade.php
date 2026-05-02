<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Kampung Sumbaralam - Resort Experience</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS v4 via CDN for high compatibility and speed -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .bg-resort {
            background-image: linear-gradient(to bottom, rgba(237, 244, 237, 0.8), rgba(244, 248, 244, 0.9)), url('/uploads/latarbelakang.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .text-glow:hover {
            text-shadow: 0 0 12px rgba(34, 197, 94, 0.4);
        }
    </style>
</head>
<body class="bg-resort min-h-screen flex flex-col justify-between text-gray-800 selection:bg-emerald-200">

    <!-- Header Section -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center animate-fade-in">
        <a href="{{ route('landing') }}" class="flex items-center space-x-3 group">
            <div class="bg-emerald-600 text-white p-3 rounded-2xl shadow-lg shadow-emerald-500/30 group-hover:scale-105 transition duration-300">
                <i class="fa-solid fa-leaf text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-emerald-900 group-hover:text-emerald-700 transition duration-300">Sumbaralam</h1>
                <p class="text-xs text-emerald-600 tracking-wide font-medium uppercase">Kampung Resort & Spa</p>
            </div>
        </a>
        <a href="{{ route('admin.login') }}" class="flex items-center space-x-2 bg-white/80 hover:bg-emerald-600 hover:text-white px-4 py-2.5 rounded-xl border border-emerald-100 shadow-sm text-sm font-semibold text-emerald-800 backdrop-blur-sm transition-all duration-300 hover:shadow-emerald-500/20 hover:scale-102">
            <i class="fa-solid fa-user-shield"></i>
            <span>Portal Admin</span>
        </a>
    </header>

    <!-- Main Section -->
    <main class="max-w-4xl mx-auto w-full px-6 py-10 flex-grow flex flex-col justify-center">
        <!-- Hero and Form Container -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 items-center">
            
            <!-- Left: Hero Text -->
            <div class="md:col-span-5 text-left space-y-6 animate-fade-in" style="animation-delay: 150ms;">
                <span class="bg-emerald-100 text-emerald-800 font-bold px-4 py-1.5 rounded-full text-xs uppercase tracking-wider">Review Experience</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-emerald-900 leading-tight">
                    Bagikan Momen <span class="text-emerald-600">Terbaik Anda</span>
                </h2>
                <p class="text-gray-600 text-base leading-relaxed">
                    Setiap detik keindahan di Kampung Sumbaralam tercipta untuk kenyamanan Anda. Ceritakan pengalaman Anda dan bantu kami terus menyajikan pelayanan yang sempurna.
                </p>
                <!-- Key Attributes -->
                <div class="space-y-3 pt-2">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                        <span class="text-sm text-gray-700 font-medium">Analisis Otomatis untuk Peningkatan Mutu</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                        <span class="text-sm text-gray-700 font-medium">Evaluasi Dimensi SERVQUAL</span>
                    </div>
                </div>
            </div>

            <!-- Right: Review Form Card -->
            <div class="md:col-span-7 animate-fade-in" style="animation-delay: 300ms;">
                <div class="glass rounded-3xl p-8 shadow-2xl shadow-emerald-900/10 border border-emerald-50/50">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Formulir Ulasan Tamu</h3>
                    <p class="text-sm text-gray-500 mb-6">Cerita Anda sangat berharga bagi kami.</p>

                    @if(session('success'))
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl mb-6 flex items-start space-x-3 animate-bounce">
                            <i class="fa-solid fa-circle-check text-xl text-emerald-600 mt-0.5"></i>
                            <div>
                                <h4 class="font-bold text-sm">Berhasil Terkirim!</h4>
                                <p class="text-xs text-emerald-700 mt-1 leading-relaxed">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-100 text-red-800 px-5 py-4 rounded-2xl mb-6 flex items-start space-x-3">
                            <i class="fa-solid fa-circle-exclamation text-xl text-red-600 mt-0.5"></i>
                            <div class="text-xs">
                                <ul class="list-disc pl-3 space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('reviews.store') }}" method="POST" class="space-y-5">
                        @csrf
                        
                        <!-- Guest Info Rows -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs font-bold text-emerald-900 uppercase tracking-wide mb-1.5">Nama Lengkap</label>
                                <input type="text" name="name" id="name" placeholder="cth: Budi Santoso" value="{{ old('name') }}"
                                    class="w-full bg-white/80 border border-emerald-100 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all duration-200 shadow-sm">
                            </div>
                            <div>
                                <label for="email" class="block text-xs font-bold text-emerald-900 uppercase tracking-wide mb-1.5">Email (Opsional)</label>
                                <input type="email" name="email" id="email" placeholder="cth: budi@email.com" value="{{ old('email') }}"
                                    class="w-full bg-white/80 border border-emerald-100 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all duration-200 shadow-sm">
                            </div>
                        </div>

                        <!-- Date & Stars Row -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="visit_date" class="block text-xs font-bold text-emerald-900 uppercase tracking-wide mb-1.5">Tanggal Kunjungan</label>
                                <input type="date" name="visit_date" id="visit_date" required value="{{ old('visit_date', date('Y-m-d')) }}"
                                    class="w-full bg-white/80 border border-emerald-100 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all duration-200 shadow-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-emerald-900 uppercase tracking-wide mb-1.5">Rating Pengalaman</label>
                                <div class="flex items-center space-x-2 bg-white/80 border border-emerald-100 rounded-xl px-4 py-2.5 shadow-sm h-[46px]">
                                    <input type="hidden" name="rating" id="rating" value="{{ old('rating', 5) }}">
                                    @for($i = 1; $i <= 5; $i++)
                                        <button type="button" onclick="setRating({{ $i }})" id="star-{{ $i }}" class="text-amber-400 text-2xl hover:scale-115 transition transform duration-150 outline-none">
                                            <i class="fa-solid fa-star"></i>
                                        </button>
                                    @endfor
                                    <span id="rating-text" class="text-sm font-semibold text-gray-600 ml-2">5/5</span>
                                </div>
                            </div>
                        </div>

                        <!-- Review Text -->
                        <div>
                            <label for="review_text" class="block text-xs font-bold text-emerald-900 uppercase tracking-wide mb-1.5">Ulasan Pengalaman</label>
                            <textarea name="review_text" id="review_text" rows="4" required placeholder="Tuliskan ulasan Anda tentang kebersihan, kenyamanan, serta keramahan staff kami..."
                                class="w-full bg-white/80 border border-emerald-100 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all duration-200 shadow-sm min-h-[100px]">{{ old('review_text') }}</textarea>
                        </div>

                        <!-- CTA Button -->
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3.5 rounded-xl transition duration-300 transform hover:scale-102 hover:shadow-lg hover:shadow-emerald-500/20 flex justify-center items-center space-x-2 cursor-pointer">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Kirim Ulasan</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-7xl mx-auto px-6 py-6 border-t border-emerald-100 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500 space-y-4 md:space-y-0">
        <p>&copy; 2026 Ulasan Kampung Sumbaralam. Hak Cipta Dilindungi.</p>
        <div class="flex items-center space-x-4">
            <span class="flex items-center space-x-1">
                <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                <span class="font-medium text-gray-600">Analisis Sentimen & SERVQUAL Otomatis</span>
            </span>
        </div>
    </footer>

    <script>
        function setRating(val) {
            document.getElementById('rating').value = val;
            document.getElementById('rating-text').innerText = val + '/5';
            for (let i = 1; i <= 5; i++) {
                let star = document.getElementById('star-' + i);
                if (i <= val) {
                    star.innerHTML = '<i class="fa-solid fa-star"></i>';
                    star.classList.remove('text-gray-300');
                    star.classList.add('text-amber-400');
                } else {
                    star.innerHTML = '<i class="fa-regular fa-star"></i>';
                    star.classList.remove('text-amber-400');
                    star.classList.add('text-gray-300');
                }
            }
        }
        // Initialize star colors on page load
        setRating(parseInt(document.getElementById('rating').value) || 5);
    </script>
</body>
</html>
