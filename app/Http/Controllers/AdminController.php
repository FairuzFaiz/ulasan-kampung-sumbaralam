<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class AdminController extends Controller
{
    /**
     * Show admin login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Handle login submission.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('email');
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    /**
     * Admin Dashboard analytics & table with sorting, filtering, and insights.
     */
    public function dashboard(Request $request)
    {
        $query = Review::query();

        // 1. Filtering
        if ($request->filled('sentiment')) {
            $query->where('sentiment', $request->sentiment);
        }
        if ($request->filled('dimension')) {
            $query->where('servqual_dimension', $request->dimension);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('visit_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('visit_date', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('review_text', 'like', "%{$s}%");
            });
        }

        // 2. Sorting
        $sortBy = $request->get('sort_by', 'visit_date');
        $sortDir = $request->get('sort_dir', 'desc');
        if (!in_array($sortBy, ['visit_date', 'rating'])) {
            $sortBy = 'visit_date';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'desc';
        }
        $query->orderBy($sortBy, $sortDir);

        // Cloned queries for KPIs and Analytics
        $totalReviews = Review::count();
        $avgRating = round(Review::avg('rating') ?? 0, 1);
        $positiveReviews = Review::where('sentiment', 'Positif')->count();
        $negativeReviews = Review::where('sentiment', 'Negatif')->count();
        $netralReviews = Review::where('sentiment', 'Netral')->count();

        $pctPositive = $totalReviews > 0 ? round(($positiveReviews / $totalReviews) * 100, 1) : 0;
        $pctNegative = $totalReviews > 0 ? round(($negativeReviews / $totalReviews) * 100, 1) : 0;

        // Sentiment Chart Data
        $sentimentStats = [
            'Positif' => $positiveReviews,
            'Netral' => $netralReviews,
            'Negatif' => $negativeReviews
        ];

        // Dimension Chart Data
        $tangibilityCount = Review::where('servqual_dimension', 'Tangibility')->count();
        $responsivenessCount = Review::where('servqual_dimension', 'Responsiveness')->count();
        $assuranceCount = Review::where('servqual_dimension', 'Assurance')->count();
        $empathyCount = Review::where('servqual_dimension', 'Empathy')->count();
        $responsibilityCount = Review::where('servqual_dimension', 'Responsibility')->count();

        $dimensionStats = [
            'Tangibility' => $tangibilityCount,
            'Responsiveness' => $responsivenessCount,
            'Assurance' => $assuranceCount,
            'Empathy' => $empathyCount,
            'Responsibility' => $responsibilityCount,
        ];

        // Timeline Analytics Data
        $timelineData = Review::selectRaw('visit_date, count(*) as count')
            ->groupBy('visit_date')
            ->orderBy('visit_date', 'asc')
            ->get();

        // 3. Keyword Highlighting and Cloud Extraction
        // Extraction of top words in positive/negative reviews
        $posWords = $this->extractCommonKeywords('Positif');
        $negWords = $this->extractCommonKeywords('Negatif');

        // Automatic Insight logic
        $insights = [];
        if ($responsivenessCount > $tangibilityCount && $responsivenessCount > $assuranceCount && $responsivenessCount > $empathyCount) {
            $insights[] = "Banyak ulasan berkaitan dengan Dimensi Responsiveness (Kecepatan Pelayanan). Tim perlu mengoptimalkan waktu tanggap.";
        } else if ($tangibilityCount > 0) {
            $insights[] = "Dimensi Tangibility (Fasilitas & Kebersihan) mendapat banyak sorotan dari tamu.";
        }

        if ($pctPositive >= 70) {
            $insights[] = "Tingkat kepuasan tamu sangat tinggi ({$pctPositive}% Positif). Teruskan pelayanan luar biasa ini!";
        } elseif ($pctNegative >= 30) {
            $insights[] = "Tingkat keluhan tamu cukup tinggi ({$pctNegative}% Negatif). Harap lakukan peninjauan operasional segera.";
        }

        if (empty($insights)) {
            $insights[] = "Keseimbangan sentimen dan dimensi cukup stabil. Pertahankan performa resort.";
        }

        // 4. Pagination
        $reviews = $query->paginate(5)->withQueryString();

        return view('admin.dashboard', compact(
            'reviews',
            'totalReviews',
            'avgRating',
            'positiveReviews',
            'negativeReviews',
            'pctPositive',
            'pctNegative',
            'sentimentStats',
            'dimensionStats',
            'timelineData',
            'posWords',
            'negWords',
            'insights',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Extract top keywords from reviews of a specific sentiment
     */
    private function extractCommonKeywords($sentiment)
    {
        $reviews = Review::where('sentiment', $sentiment)->pluck('review_text')->toArray();
        $text = implode(' ', $reviews);
        $text = strtolower($text);

        // Remove typical Indonesian stop words
        $stopWords = [
            'yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'pada', 'dengan', 'adalah',
            'itu', 'ini', 'saya', 'kami', 'kita', 'dia', 'mereka', 'ada', 'tidak',
            'bukan', 'akan', 'sudah', 'telah', 'bisa', 'dapat', 'oleh', 'juga',
            'karena', 'seperti', 'tersebut'
        ];

        // Extract words
        preg_match_all('/\b[a-z]{4,20}\b/', $text, $matches);
        $words = $matches[0] ?? [];

        $wordFreq = [];
        foreach ($words as $w) {
            if (!in_array($w, $stopWords)) {
                $wordFreq[$w] = ($wordFreq[$w] ?? 0) + 1;
            }
        }

        arsort($wordFreq);
        return array_slice($wordFreq, 0, 5, true);
    }

    /**
     * Export to CSV
     */
    public function exportCsv()
    {
        $reviews = Review::all();
        $filename = "ulasan_kampung_sumbaralam_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($reviews) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nama Tamu', 'Email', 'Tanggal Kunjungan', 'Rating', 'Ulasan', 'Sentimen', 'Dimensi SERVQUAL']);

            foreach ($reviews as $r) {
                fputcsv($file, [
                    $r->name,
                    $r->email,
                    $r->visit_date,
                    $r->rating,
                    $r->review_text,
                    $r->sentiment,
                    $r->servqual_dimension
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Printable PDF/Print view
     */
    public function exportPdf()
    {
        $reviews = Review::all();
        return view('admin.export-pdf', compact('reviews'));
    }
}
