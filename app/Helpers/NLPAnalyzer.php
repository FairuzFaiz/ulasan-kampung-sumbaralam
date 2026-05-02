<?php

namespace App\Helpers;

class NLPAnalyzer
{
    protected static $positiveKeywords = [
        'puas', 'senang', 'bagus', 'keren', 'ramah', 'cepat', 'bersih', 'aman',
        'mantap', 'indah', 'nyaman', 'peduli', 'baik', 'rapi', 'lengkap', 'luar biasa',
        'memuaskan', 'sopan', 'senyum', 'terima kasih', 'rekomendasi'
    ];

    protected static $negativeKeywords = [
        'kecewa', 'buruk', 'licin', 'kotor', 'lambat', 'jelek', 'mati', 'tidak berfungsi',
        'keluhan', 'rusak', 'mahal', 'bahaya', 'kurang', 'lama', 'tidak ramah', 'berdebu',
        'bau', 'parah', 'menyesal'
    ];

    protected static $dimensionKeywords = [
        'Tangibility' => [
            'fasilitas', 'kebersihan', 'tampilan', 'kamar', 'toilet', 'menu', 'pemandangan',
            'kasur', 'kolam', 'parkir', 'bangunan', 'kotor', 'bersih', 'rapi', 'air panas',
            'ac', 'makanan', 'sarapan', 'pemandangan', 'toilet', 'lantai', 'debu'
        ],
        'Responsiveness' => [
            'kecepatan', 'respon', 'lambat', 'cepat', 'langsung', 'tanggap', 'gerak cepat',
            'buru-buru', 'tunggu', 'lama', 'menunggu', 'segera', 'lambat merespon', 'fast response'
        ],
        'Assurance' => [
            'kepercayaan', 'keamanan', 'aman', 'bahaya', 'jaminan', 'pasti', 'percaya',
            'kunci', 'kehilangan', 'safety', 'kompeten', 'ahli'
        ],
        'Empathy' => [
            'ramah', 'kepedulian', 'sopan', 'peduli', 'tulus', 'senyum', 'sambutan',
            'hangat', 'sapa', 'mengerti', 'perhatian', 'membantu', 'dihargai', 'keluarga'
        ],
        'Responsibility' => [
            'tanggung jawab', 'tanggungjawab', 'bertanggung jawab', 'komitmen', 'ganti rugi',
            'solusi', 'kejelasan', 'kesalahan', 'menyelesaikan', 'mengatasi'
        ]
    ];

    /**
     * Analyze text sentiment
     */
    public static function analyzeSentiment(string $text): string
    {
        $text = strtolower($text);
        $posCount = 0;
        $negCount = 0;

        foreach (self::$positiveKeywords as $word) {
            if (str_contains($text, $word)) {
                $posCount++;
            }
        }

        foreach (self::$negativeKeywords as $word) {
            if (str_contains($text, $word)) {
                $negCount++;
            }
        }

        if ($posCount > $negCount) {
            return 'Positif';
        } elseif ($negCount > $posCount) {
            return 'Negatif';
        }

        return 'Netral';
    }

    /**
     * Map text to SERVQUAL dimensions
     */
    public static function analyzeDimension(string $text): string
    {
        $text = strtolower($text);
        $dimensionScores = [
            'Tangibility' => 0,
            'Responsiveness' => 0,
            'Assurance' => 0,
            'Empathy' => 0,
            'Responsibility' => 0,
        ];

        foreach (self::$dimensionKeywords as $dimension => $keywords) {
            foreach ($keywords as $word) {
                if (str_contains($text, $word)) {
                    $dimensionScores[$dimension]++;
                }
            }
        }

        $maxScore = max($dimensionScores);

        if ($maxScore === 0) {
            return 'Tangibility'; // default dimension
        }

        foreach ($dimensionScores as $dimension => $score) {
            if ($score === $maxScore) {
                return $dimension;
            }
        }

        return 'Tangibility';
    }
}
