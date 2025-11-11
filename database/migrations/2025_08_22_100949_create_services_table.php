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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('guided_wine_tasting')->nullable();
            $table->json('meal')->nullable();
            $table->json('cellar_tour')->nullable();
            $table->json('vineyard_tour')->nullable();
            $table->json('own_accomodation')->nullable();
            $table->json('event_venue')->nullable();
            $table->json('bank_card_payment')->nullable();
            $table->json('szep_card_payment')->nullable();
            $table->json('wifi')->nullable();
            $table->json('own_parking')->nullable();
            $table->json('barrier_free')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
