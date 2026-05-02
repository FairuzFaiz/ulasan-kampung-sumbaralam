<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Kampung Sumbaralam - Report</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS v4 via CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 p-8">

    <div class="max-w-5xl mx-auto bg-white p-10 rounded-2xl border border-slate-200 shadow-sm">
        <!-- Header -->
        <header class="flex justify-between items-center border-b border-slate-200 pb-6 mb-8">
            <div>
                <h1 class="text-2xl font-black text-slate-900 leading-tight">Ulasan Kampung Sumbaralam</h1>
                <p class="text-sm text-slate-500 mt-1">Laporan Resmi Ulasan & Analisis Sentimen SERVQUAL Tamu Resort</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-400">Tanggal Unduh:</p>
                <p class="text-sm font-bold text-slate-700">{{ date('d M Y, H:i') }}</p>
            </div>
        </header>

        <!-- KPI summary row -->
        <section class="grid grid-cols-4 gap-4 mb-8">
            <div class="border border-slate-100 p-4 rounded-xl text-center">
                <p class="text-xs font-semibold text-slate-400 tracking-wide uppercase">Total Ulasan</p>
                <p class="text-xl font-black text-slate-800 mt-1">{{ $reviews->count() }}</p>
            </div>
            <div class="border border-slate-100 p-4 rounded-xl text-center">
                <p class="text-xs font-semibold text-slate-400 tracking-wide uppercase">Rata-Rata Rating</p>
                <p class="text-xl font-black text-slate-800 mt-1">{{ round($reviews->avg('rating'), 1) }}/5</p>
            </div>
            <div class="border border-slate-100 p-4 rounded-xl text-center">
                <p class="text-xs font-semibold text-slate-400 tracking-wide uppercase">Sentimen Positif</p>
                <p class="text-xl font-black text-emerald-600 mt-1">{{ $reviews->where('sentiment', 'Positif')->count() }}</p>
            </div>
            <div class="border border-slate-100 p-4 rounded-xl text-center">
                <p class="text-xs font-semibold text-slate-400 tracking-wide uppercase">Sentimen Negatif</p>
                <p class="text-xl font-black text-red-600 mt-1">{{ $reviews->where('sentiment', 'Negatif')->count() }}</p>
            </div>
        </section>

        <!-- Printable review table -->
        <div class="overflow-x-auto border border-slate-100 rounded-xl mb-8">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 border-b border-slate-200">
                        <th class="p-3.5 font-bold uppercase tracking-wide">Nama Tamu</th>
                        <th class="p-3.5 font-bold uppercase tracking-wide">Tanggal</th>
                        <th class="p-3.5 font-bold uppercase tracking-wide">Ulasan</th>
                        <th class="p-3.5 font-bold uppercase tracking-wide">Sentimen</th>
                        <th class="p-3.5 font-bold uppercase tracking-wide">Dimensi SERVQUAL</th>
                        <th class="p-3.5 font-bold uppercase tracking-wide">Rating</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reviews as $review)
                        <tr>
                            <td class="p-3.5 font-bold text-slate-800">{{ $review->name }}</td>
                            <td class="p-3.5 text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($review->visit_date)->format('d M Y') }}</td>
                            <td class="p-3.5 text-slate-600 leading-relaxed">{{ $review->review_text }}</td>
                            <td class="p-3.5">
                                <span class="font-bold text-[10px] uppercase {{ $review->sentiment == 'Positif' ? 'text-emerald-600' : ($review->sentiment == 'Negatif' ? 'text-red-600' : 'text-slate-400') }}">
                                    {{ $review->sentiment }}
                                </span>
                            </td>
                            <td class="p-3.5 text-slate-700 font-medium">{{ $review->servqual_dimension }}</td>
                            <td class="p-3.5 font-bold text-amber-500">{{ $review->rating }}/5</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-slate-400">Tidak ada ulasan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Print action tools -->
        <div class="no-print flex justify-end space-x-3 pt-4 border-t border-slate-100">
            <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow-sm cursor-pointer flex items-center space-x-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
            <button onclick="window.close()" class="bg-white hover:bg-slate-100 text-slate-600 font-bold px-5 py-2.5 rounded-xl border border-slate-200 text-xs transition cursor-pointer flex items-center space-x-2">
                <i class="fa-solid fa-xmark"></i>
                <span>Tutup Halaman</span>
            </button>
        </div>
    </div>

</body>
</html>
