<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Admin
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin Sumbaralam',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Create Sample Reviews
        $samples = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'visit_date' => '2026-04-10',
                'rating' => 5,
                'review_text' => 'Pemandangan resort sangat indah dan bersih. Kamar tertata rapi dan fasilitasnya lengkap.',
                'sentiment' => 'Positif',
                'servqual_dimension' => 'Tangibility'
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@yahoo.com',
                'visit_date' => '2026-04-12',
                'rating' => 4,
                'review_text' => 'Staff sangat cepat membantu ketika AC di kamar kami mati. Responnya cepat sekali.',
                'sentiment' => 'Positif',
                'servqual_dimension' => 'Responsiveness'
            ],
            [
                'name' => 'Agus Wijaya',
                'email' => 'agus@outlook.com',
                'visit_date' => '2026-04-15',
                'rating' => 2,
                'review_text' => 'Air panas tidak berfungsi saat malam hari. Pelayanannya kurang cepat merespon keluhan saya.',
                'sentiment' => 'Negatif',
                'servqual_dimension' => 'Responsiveness'
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@gmail.com',
                'visit_date' => '2026-04-18',
                'rating' => 5,
                'review_text' => 'Keamanan resort luar biasa, saya merasa sangat aman membawa anak-anak menginap di sini.',
                'sentiment' => 'Positif',
                'servqual_dimension' => 'Assurance'
            ],
            [
                'name' => 'Ahmad Dani',
                'email' => 'dani@gmail.com',
                'visit_date' => '2026-04-20',
                'rating' => 4,
                'review_text' => 'Keramahan seluruh staff membuat kami merasa sangat dihargai dan dipedulikan.',
                'sentiment' => 'Positif',
                'servqual_dimension' => 'Empathy'
            ],
            [
                'name' => 'Eka Prasetya',
                'email' => 'eka@gmail.com',
                'visit_date' => '2026-04-22',
                'rating' => 3,
                'review_text' => 'Kamarnya lumayan bagus, tapi menu makanan sarapan kurang bervariasi.',
                'sentiment' => 'Netral',
                'servqual_dimension' => 'Tangibility'
            ],
            [
                'name' => 'Faisal Reza',
                'email' => 'faisal@gmail.com',
                'visit_date' => '2026-04-25',
                'rating' => 1,
                'review_text' => 'Lantai toilet licin dan kotor, sangat berbahaya. Tolong diperhatikan kebersihannya.',
                'sentiment' => 'Negatif',
                'servqual_dimension' => 'Tangibility'
            ],
            [
                'name' => 'Rina Melati',
                'email' => 'rina@gmail.com',
                'visit_date' => '2026-04-28',
                'rating' => 5,
                'review_text' => 'Pelayanannya sangat ramah, penuh senyum dan sangat membantu saat check-in.',
                'sentiment' => 'Positif',
                'servqual_dimension' => 'Empathy'
            ],
        ];

        foreach ($samples as $sample) {
            Review::create($sample);
        }
    }
}
