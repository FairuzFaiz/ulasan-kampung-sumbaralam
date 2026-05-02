<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->date('visit_date');
            $table->integer('rating');
            $table->text('review_text');
            $table->string('sentiment')->default('Netral'); // Positif, Netral, Negatif
            $table->string('servqual_dimension')->default('General'); // Tangibility, Responsiveness, Assurance, Empathy
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
