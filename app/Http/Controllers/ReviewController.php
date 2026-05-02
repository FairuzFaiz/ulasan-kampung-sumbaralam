<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Helpers\NLPAnalyzer;

class ReviewController extends Controller
{
    /**
     * Show the landing page.
     */
    public function index()
    {
        return view('landing');
    }

    /**
     * Store a new review.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'visit_date' => 'required|date',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|min:5',
        ]);

        // Process automatic analysis using the NLPAnalyzer helper
        $sentiment = NLPAnalyzer::analyzeSentiment($validated['review_text']);
        $dimension = NLPAnalyzer::analyzeDimension($validated['review_text']);

        // Create Review
        Review::create([
            'name' => $validated['name'] ?? 'Tamu Anonim',
            'email' => $validated['email'] ?? 'anonim@sumbaralam.id',
            'visit_date' => $validated['visit_date'],
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'sentiment' => $sentiment,
            'servqual_dimension' => $dimension,
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas ulasan Anda! Kami sangat menghargai feedback Anda.');
    }
}
