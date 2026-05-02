<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ulasan Kampung Sumbaralam</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Tailwind CSS v4 via CDN for high compatibility -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(156, 163, 175, 0.3);
            border-radius: 4px;
        }

        /* 100% Robust Vanilla CSS Override for class-based Dark Mode */
        html.dark body {
            background-color: #0f172a !important;
            color: #f1f5f9 !important;
        }
        html.dark aside,
        html.dark div.bg-white\/70,
        html.dark section.bg-white\/70 {
            background-color: rgba(30, 41, 59, 0.85) !important;
            border-color: rgba(71, 85, 105, 0.5) !important;
            color: #f1f5f9 !important;
        }
        html.dark input, 
        html.dark select, 
        html.dark textarea {
            background-color: rgba(15, 23, 42, 0.6) !important;
            border-color: rgba(71, 85, 105, 0.5) !important;
            color: #f1f5f9 !important;
        }
        html.dark th {
            background-color: rgba(15, 23, 42, 0.4) !important;
            color: #cbd5e1 !important;
        }
        html.dark h1, html.dark h2, html.dark h3, html.dark p, html.dark span {
            color: #f1f5f9 !important;
        }
        html.dark .text-slate-500, html.dark .text-slate-400 {
            color: #94a3b8 !important;
        }
        html.dark .text-slate-600 {
            color: #cbd5e1 !important;
        }
        html.dark tr:hover {
            background-color: rgba(71, 85, 105, 0.25) !important;
        }
    </style>
    <script>
        // Check local storage for theme
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 min-h-screen flex selection:bg-emerald-200/50 transition-colors duration-300">

    <!-- Sidebar -->
    <aside class="w-72 bg-white/70 dark:bg-slate-800/80 backdrop-blur-md border-r border-slate-100 dark:border-slate-700/60 min-h-screen p-6 flex flex-col justify-between fixed top-0 left-0 bottom-0 z-30 transition-all duration-300">
        <div>
            <!-- Logo area -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 mb-10 group">
                <div class="bg-emerald-600 text-white p-3 rounded-2xl shadow-lg shadow-emerald-500/20 transition group-hover:scale-105">
                    <i class="fa-solid fa-chart-line text-lg"></i>
                </div>
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 dark:text-white leading-tight">Sumbaralam</h2>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 tracking-wide font-medium uppercase">Dashboard Admin</p>
                </div>
            </a>

            <!-- Navigation Items -->
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3.5 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 px-4 py-3.5 rounded-2xl font-bold text-sm border border-emerald-100/50 dark:border-emerald-800/50 transition">
                    <i class="fa-solid fa-square-poll-vertical text-lg"></i>
                    <span>Analisis Ulasan</span>
                </a>
                <a href="{{ route('landing') }}" target="_blank" class="flex items-center space-x-3.5 hover:bg-slate-100 dark:hover:bg-slate-700/40 text-slate-600 dark:text-slate-400 px-4 py-3.5 rounded-2xl font-semibold text-sm transition">
                    <i class="fa-solid fa-globe text-lg"></i>
                    <span>Lihat Halaman Publik</span>
                </a>
            </nav>
        </div>

        <!-- Theme Toggle + Logout Bottom -->
        <div class="space-y-4">
            <!-- Dark Mode Toggle -->
            <button onclick="toggleTheme()" class="w-full flex items-center justify-between hover:bg-slate-100 dark:hover:bg-slate-700/40 text-slate-600 dark:text-slate-300 px-4 py-3 rounded-2xl font-semibold text-sm transition cursor-pointer border border-transparent hover:border-slate-200 dark:hover:border-slate-600">
                <div class="flex items-center space-x-3.5">
                    <i id="theme-icon" class="fa-solid fa-moon text-lg"></i>
                    <span id="theme-text">Mode Gelap</span>
                </div>
                <div class="w-10 h-6 bg-slate-200 dark:bg-slate-600 rounded-full p-1 transition-all flex duration-300 items-center justify-start dark:justify-end">
                    <div class="w-4 h-4 bg-white dark:bg-emerald-400 rounded-full shadow-md"></div>
                </div>
            </button>

            <!-- User Status & Logout -->
            <div class="border-t border-slate-100 dark:border-slate-700 pt-4 flex flex-col space-y-3">
                <div class="flex items-center space-x-3 px-2">
                    <div class="bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 p-2.5 rounded-xl">
                        <i class="fa-solid fa-circle-user text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Admin Sumbaralam</p>
                        <p class="text-[10px] font-semibold tracking-wider text-emerald-600 dark:text-emerald-400 uppercase">Resort Analytics</p>
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 bg-red-50 hover:bg-red-100 dark:bg-red-950/20 dark:hover:bg-red-900/40 text-red-600 dark:text-red-400 px-4 py-3.5 rounded-2xl font-bold text-sm transition cursor-pointer border border-red-100/40 dark:border-red-900/40">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Workspace Content Area -->
    <div class="ml-72 flex-grow p-8 max-w-7xl mx-auto w-full">

        <!-- Top Header with Page Info -->
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Ulasan & Analisis Sentimen</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Dashboard Analitik Terintegrasi Dimensi SERVQUAL Kampung Sumbaralam</p>
            </div>
            <!-- Export Tools -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.export.csv') }}" class="flex items-center space-x-2 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-600 dark:hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm hover:scale-103 transform transition duration-300">
                    <i class="fa-solid fa-file-excel"></i>
                    <span>Ekspor CSV</span>
                </a>
                <a href="{{ route('admin.export.pdf') }}" target="_blank" class="flex items-center space-x-2 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold shadow-sm hover:scale-103 transform transition duration-300">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Cetak PDF</span>
                </a>
            </div>
        </header>

        <!-- KPI Cards Grid -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total ulasan -->
            <div class="bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm transition hover:shadow-md hover:border-emerald-100">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 p-3 rounded-2xl">
                        <i class="fa-solid fa-comments text-xl"></i>
                    </div>
                    <span class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-500 font-bold px-2 py-0.5 rounded-full">Keseluruhan</span>
                </div>
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400">Total Ulasan</h3>
                <p class="text-3xl font-black text-slate-900 dark:text-white mt-1">{{ $totalReviews }}</p>
            </div>

            <!-- % positif -->
            <div class="bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm transition hover:shadow-md hover:border-emerald-100">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 p-3 rounded-2xl">
                        <i class="fa-solid fa-face-smile text-xl"></i>
                    </div>
                    <span class="text-xs bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 font-bold px-2 py-0.5 rounded-full">{{ $positiveReviews }} ulasan</span>
                </div>
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400">Sentimen Positif</h3>
                <p class="text-3xl font-black text-emerald-600 dark:text-emerald-400 mt-1">{{ $pctPositive }}%</p>
            </div>

            <!-- % negatif -->
            <div class="bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm transition hover:shadow-md hover:border-emerald-100">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 p-3 rounded-2xl">
                        <i class="fa-solid fa-face-frown text-xl"></i>
                    </div>
                    <span class="text-xs bg-red-50 dark:bg-red-900/40 text-red-600 font-bold px-2 py-0.5 rounded-full">{{ $negativeReviews }} ulasan</span>
                </div>
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400">Sentimen Negatif</h3>
                <p class="text-3xl font-black text-red-600 dark:text-red-400 mt-1">{{ $pctNegative }}%</p>
            </div>

            <!-- rata-rata rating -->
            <div class="bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm transition hover:shadow-md hover:border-emerald-100">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 p-3 rounded-2xl">
                        <i class="fa-solid fa-star text-xl"></i>
                    </div>
                    <span class="text-xs bg-amber-50 dark:bg-amber-900/40 text-amber-600 font-bold px-2 py-0.5 rounded-full">Skala 5</span>
                </div>
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400">Rata-rata Rating</h3>
                <p class="text-3xl font-black text-slate-900 dark:text-white mt-1">{{ $avgRating }}<span class="text-base text-gray-400 font-medium">/5</span></p>
            </div>
        </section>

        <!-- Charts Grid & Analytics Insights -->
        <section class="grid grid-cols-1 xl:grid-cols-12 gap-8 mb-10">
            <!-- Line/Pie Chart -->
            <div class="xl:col-span-8 bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center space-x-2">
                    <i class="fa-solid fa-chart-area text-emerald-600"></i>
                    <span>Analisis Tren Kunjungan & Sentimen</span>
                </h3>
                <div class="w-full relative h-[320px]">
                    <canvas id="timelineChart"></canvas>
                </div>
            </div>

            <!-- Sentiment & SERVQUAL Dimensions Pie & Bar -->
            <div class="xl:col-span-4 bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center space-x-2">
                    <i class="fa-solid fa-chart-pie text-emerald-600"></i>
                    <span>Distribusi Sentimen</span>
                </h3>
                <div class="w-full relative h-[280px] flex items-center justify-center">
                    <canvas id="sentimentPieChart"></canvas>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-12 gap-8 mb-10">
            <!-- SERVQUAL Distribution bar chart -->
            <div class="xl:col-span-6 bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center space-x-2">
                    <i class="fa-solid fa-chart-simple text-emerald-600"></i>
                    <span>Dimensi SERVQUAL</span>
                </h3>
                <div class="w-full relative h-[250px]">
                    <canvas id="dimensionBarChart"></canvas>
                </div>
            </div>

            <!-- Insights Section -->
            <div class="xl:col-span-6 bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center space-x-2">
                        <i class="fa-solid fa-wand-magic-sparkles text-emerald-600"></i>
                        <span>Insight Otomatis Sistem (NLP)</span>
                    </h3>
                    <div class="space-y-3">
                        @foreach($insights as $insight)
                            <div class="bg-emerald-50/50 dark:bg-emerald-900/20 text-emerald-900 dark:text-emerald-100 border border-emerald-100/80 dark:border-emerald-800/60 p-4 rounded-2xl flex items-start space-x-3">
                                <i class="fa-solid fa-lightbulb text-emerald-600 text-lg mt-0.5"></i>
                                <span class="text-sm font-medium leading-relaxed">{{ $insight }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Notification dynamic alerts -->
                @if($negativeReviews > 0)
                    <div class="bg-red-50/50 dark:bg-red-950/20 text-red-900 dark:text-red-100 border border-red-100/80 dark:border-red-900/60 p-3.5 rounded-2xl flex items-center space-x-3 mt-4 animate-pulse">
                        <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                        <span class="text-xs font-semibold leading-relaxed">Tindakan Diperlukan: Ada ulasan negatif baru. Harap tinjau ulasan untuk tindak lanjut cepat!</span>
                    </div>
                @endif
            </div>
        </section>

        <!-- Advanced Analytics & Highlights: Keywords and Word Cloud -->
        <section class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-10">
            <!-- Positive Top Words -->
            <div class="bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center space-x-2">
                    <i class="fa-solid fa-fire text-emerald-600"></i>
                    <span>Kata Kunci Populer (Ulasan Positif)</span>
                </h3>
                @if(count($posWords) > 0)
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($posWords as $word => $count)
                            <span class="bg-emerald-50 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-200 hover:scale-105 transform border border-emerald-100 dark:border-emerald-800 px-3.5 py-1.5 rounded-xl font-bold text-sm tracking-wide transition cursor-default">
                                <i class="fa-solid fa-arrow-trend-up text-emerald-600 mr-1.5"></i>
                                {{ $word }} ({{ $count }})
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-400">Tidak ada data kata kunci positif.</p>
                @endif
            </div>

            <!-- Negative Top Words -->
            <div class="bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center space-x-2">
                    <i class="fa-solid fa-fire text-red-600"></i>
                    <span>Kata Kunci Populer (Ulasan Negatif)</span>
                </h3>
                @if(count($negWords) > 0)
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($negWords as $word => $count)
                            <span class="bg-red-50 dark:bg-red-950/30 text-red-800 dark:text-red-200 hover:scale-105 transform border border-red-100 dark:border-red-900 px-3.5 py-1.5 rounded-xl font-bold text-sm tracking-wide transition cursor-default">
                                <i class="fa-solid fa-arrow-trend-down text-red-600 mr-1.5"></i>
                                {{ $word }} ({{ $count }})
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-400">Tidak ada data kata kunci negatif.</p>
                @endif
            </div>
        </section>

        <!-- Search, Filter & Table Section -->
        <section class="bg-white/70 dark:bg-slate-800/80 backdrop-blur-md p-6 rounded-3xl border border-slate-100 dark:border-slate-700/60 shadow-sm mb-6 transition">
            
            <form action="{{ route('admin.dashboard') }}" method="GET" class="space-y-4 mb-6">
                <!-- Search & Filters Wrapper -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                    
                    <!-- Text Search -->
                    <div class="lg:col-span-3">
                        <label for="search" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Cari Tamu/Ulasan</label>
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 text-slate-400"></i>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="cth: Budi"
                                class="w-full bg-white dark:bg-slate-700/50 border border-slate-200 dark:border-slate-700 rounded-xl pl-9 pr-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500 transition shadow-sm">
                        </div>
                    </div>

                    <!-- Sentiment Filter -->
                    <div class="lg:col-span-2">
                        <label for="sentiment" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Sentimen</label>
                        <select name="sentiment" id="sentiment" class="w-full bg-white dark:bg-slate-700/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500 transition shadow-sm">
                            <option value="">Semua Sentimen</option>
                            <option value="Positif" {{ request('sentiment') == 'Positif' ? 'selected' : '' }}>Positif</option>
                            <option value="Netral" {{ request('sentiment') == 'Netral' ? 'selected' : '' }}>Netral</option>
                            <option value="Negatif" {{ request('sentiment') == 'Negatif' ? 'selected' : '' }}>Negatif</option>
                        </select>
                    </div>

                    <!-- Dimension Filter -->
                    <div class="lg:col-span-2">
                        <label for="dimension" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Dimensi</label>
                        <select name="dimension" id="dimension" class="w-full bg-white dark:bg-slate-700/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500 transition shadow-sm">
                            <option value="">Semua Dimensi</option>
                            <option value="Tangibility" {{ request('dimension') == 'Tangibility' ? 'selected' : '' }}>Tangibility</option>
                            <option value="Responsiveness" {{ request('dimension') == 'Responsiveness' ? 'selected' : '' }}>Responsiveness</option>
                            <option value="Assurance" {{ request('dimension') == 'Assurance' ? 'selected' : '' }}>Assurance</option>
                            <option value="Empathy" {{ request('dimension') == 'Empathy' ? 'selected' : '' }}>Empathy</option>
                            <option value="Responsibility" {{ request('dimension') == 'Responsibility' ? 'selected' : '' }}>Responsibility</option>
                        </select>
                    </div>

                    <!-- Date range From -->
                    <div class="lg:col-span-2">
                        <label for="date_from" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Tanggal Dari</label>
                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                            class="w-full bg-white dark:bg-slate-700/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500 transition shadow-sm">
                    </div>

                    <!-- Date range To -->
                    <div class="lg:col-span-2">
                        <label for="date_to" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Tanggal Sampai</label>
                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                            class="w-full bg-white dark:bg-slate-700/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500 transition shadow-sm">
                    </div>

                    <!-- CTA Buttons -->
                    <div class="lg:col-span-1">
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-600 dark:hover:bg-emerald-500 text-white font-bold p-3 rounded-xl transition cursor-pointer flex items-center justify-center">
                            <i class="fa-solid fa-filter"></i>
                        </button>
                    </div>
                </div>

                <!-- Sorting Sub-options in filter form -->
                <div class="flex items-center space-x-3 pt-1">
                    <span class="text-xs font-bold text-slate-400 tracking-wide uppercase">Urutkan:</span>
                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'visit_date', 'sort_dir' => $sortDir == 'asc' ? 'desc' : 'asc']) }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg border {{ $sortBy == 'visit_date' ? 'bg-emerald-100 dark:bg-emerald-900 border-emerald-200 text-emerald-800 dark:text-emerald-200 font-bold' : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:bg-slate-50 text-slate-600' }} transition">
                        Tanggal ({{ $sortBy == 'visit_date' && $sortDir == 'asc' ? 'Asc' : 'Desc' }})
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'rating', 'sort_dir' => $sortDir == 'asc' ? 'desc' : 'asc']) }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg border {{ $sortBy == 'rating' ? 'bg-emerald-100 dark:bg-emerald-900 border-emerald-200 text-emerald-800 dark:text-emerald-200 font-bold' : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:bg-slate-50 text-slate-600' }} transition">
                        Rating ({{ $sortBy == 'rating' && $sortDir == 'asc' ? 'Asc' : 'Desc' }})
                    </a>
                </div>
            </form>

            <!-- Table Container -->
            <div class="overflow-x-auto custom-scrollbar border border-slate-100 dark:border-slate-700/60 rounded-2xl mb-4">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-100/60 dark:bg-slate-700/40 text-slate-600 dark:text-slate-300">
                            <th class="p-4 font-extrabold uppercase tracking-wide">Nama Tamu</th>
                            <th class="p-4 font-extrabold uppercase tracking-wide">Tanggal</th>
                            <th class="p-4 font-extrabold uppercase tracking-wide">Ulasan</th>
                            <th class="p-4 font-extrabold uppercase tracking-wide">Sentimen</th>
                            <th class="p-4 font-extrabold uppercase tracking-wide">Dimensi SERVQUAL</th>
                            <th class="p-4 font-extrabold uppercase tracking-wide">Rating</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse($reviews as $review)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition duration-150">
                                <td class="p-4">
                                    <div class="flex items-center space-x-2.5">
                                        <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 flex items-center justify-center font-extrabold uppercase text-xs">
                                            {{ substr($review->name ?? 'A', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 dark:text-slate-200">{{ $review->name ?? 'Anonim' }}</p>
                                            <p class="text-[10px] text-slate-400 truncate">{{ $review->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-slate-500 dark:text-slate-400 font-medium whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($review->visit_date)->format('d M Y') }}
                                </td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 leading-relaxed min-w-[220px] max-w-[320px] truncate">
                                    {{ $review->review_text }}
                                </td>
                                <td class="p-4">
                                    @if($review->sentiment == 'Positif')
                                        <span class="bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/60 px-3 py-1 rounded-full font-bold text-[10px] uppercase tracking-wide flex items-center space-x-1.5 w-fit select-none">
                                            <i class="fa-solid fa-circle-check text-[11px]"></i>
                                            <span>Positif</span>
                                        </span>
                                    @elseif($review->sentiment == 'Negatif')
                                        <span class="bg-red-50 dark:bg-red-950 text-red-600 dark:text-red-400 border border-red-100 dark:border-red-900/60 px-3 py-1 rounded-full font-bold text-[10px] uppercase tracking-wide flex items-center space-x-1.5 w-fit select-none">
                                            <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                                            <span>Negatif</span>
                                        </span>
                                    @else
                                        <span class="bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-600 px-3 py-1 rounded-full font-bold text-[10px] uppercase tracking-wide flex items-center space-x-1.5 w-fit select-none">
                                            <i class="fa-solid fa-circle-dot text-[11px]"></i>
                                            <span>Netral</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <span class="bg-indigo-50/50 dark:bg-indigo-950/20 text-indigo-700 dark:text-indigo-300 border border-indigo-100/80 dark:border-indigo-800/60 px-3 py-1 rounded-full font-bold text-[10px] uppercase tracking-wide whitespace-nowrap select-none">
                                        {{ $review->servqual_dimension }}
                                    </span>
                                </td>
                                <td class="p-4 text-amber-500 font-bold whitespace-nowrap select-none">
                                    <div class="flex items-center space-x-1">
                                        @for($i = 1; $i <= $review->rating; $i++)
                                            <i class="fa-solid fa-star text-[11px]"></i>
                                        @endfor
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-sm font-semibold text-slate-400">
                                    <i class="fa-regular fa-folder-open text-xl mb-1 block"></i>
                                    Tidak ada data ulasan yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Custom Pagination -->
            @if($reviews->hasPages())
                <div class="mt-4 flex flex-col md:flex-row justify-between items-center gap-4 border-t border-slate-50 dark:border-slate-700/40 pt-4">
                    <p class="text-xs text-slate-500 font-medium">Menampilkan ulasan ke {{ $reviews->firstItem() }} sampai {{ $reviews->lastItem() }} dari total {{ $reviews->total() }} ulasan</p>
                    <div class="flex items-center space-x-2">
                        @if($reviews->onFirstPage())
                            <span class="bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-500 px-3 py-2 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 cursor-not-allowed select-none">Sebelumnya</span>
                        @else
                            <a href="{{ $reviews->previousPageUrl() }}" class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 px-3 py-2 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 transition">Sebelumnya</a>
                        @endif

                        @if($reviews->hasMorePages())
                            <a href="{{ $reviews->nextPageUrl() }}" class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 px-3 py-2 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 transition">Berikutnya</a>
                        @else
                            <span class="bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-500 px-3 py-2 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 cursor-not-allowed select-none">Berikutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>
    </div>

    <!-- Script charts and theme toggle -->
    <script>
        // 1. Dark Theme Toggle script
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
                document.getElementById('theme-icon').className = 'fa-solid fa-moon text-lg';
                document.getElementById('theme-text').innerText = 'Mode Gelap';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
                document.getElementById('theme-icon').className = 'fa-solid fa-sun text-lg';
                document.getElementById('theme-text').innerText = 'Mode Terang';
            }
        }
        // Sync icon and text on page load
        if (document.documentElement.classList.contains('dark')) {
            document.getElementById('theme-icon').className = 'fa-solid fa-sun text-lg';
            document.getElementById('theme-text').innerText = 'Mode Terang';
        }

        // 2. Setup Chart.js Charts
        // Doughnut Chart: Sentiment Distribution
        const sentimentCtx = document.getElementById('sentimentPieChart').getContext('2d');
        new Chart(sentimentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Positif', 'Netral', 'Negatif'],
                datasets: [{
                    data: [{{ $sentimentStats['Positif'] }}, {{ $sentimentStats['Netral'] }}, {{ $sentimentStats['Negatif'] }}],
                    backgroundColor: ['#10b981', '#94a3b8', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: document.documentElement.classList.contains('dark') ? '#cbd5e1' : '#334155',
                            font: { size: 11, weight: '600' }
                        }
                    }
                }
            }
        });

        // Bar Chart: SERVQUAL dimension Distribution
        const dimensionCtx = document.getElementById('dimensionBarChart').getContext('2d');
        new Chart(dimensionCtx, {
            type: 'bar',
            data: {
                labels: ['Tangibility', 'Responsiveness', 'Assurance', 'Empathy', 'Responsibility'],
                datasets: [{
                    label: 'Ulasan per Dimensi',
                    data: [
                        {{ $dimensionStats['Tangibility'] }},
                        {{ $dimensionStats['Responsiveness'] }},
                        {{ $dimensionStats['Assurance'] }},
                        {{ $dimensionStats['Empathy'] }},
                        {{ $dimensionStats['Responsibility'] }}
                    ],
                    backgroundColor: '#10b981',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: { color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b' }
                    },
                    y: {
                        ticks: {
                            color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b',
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Line Chart: Timeline Analytics Data
        const timelineCtx = document.getElementById('timelineChart').getContext('2d');
        new Chart(timelineCtx, {
            type: 'line',
            data: {
                labels: [
                    @foreach($timelineData as $d)
                        "{{ \Carbon\Carbon::parse($d->visit_date)->format('d M') }}",
                    @endforeach
                ],
                datasets: [{
                    label: 'Jumlah Ulasan',
                    data: [
                        @foreach($timelineData as $d)
                            {{ $d->count }},
                        @endforeach
                    ],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: { color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b' }
                    },
                    y: {
                        ticks: {
                            color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b',
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
