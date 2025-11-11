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
        Schema::create('opening_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('temporarily_closed')->default(false);
            $table->boolean('occasional_only')->default(false);
            $table->json('languages')->nullable();
            $table->string('other_language')->nullable();
            $table->boolean('is_seasonal')->default(false);
            $table->json('main_season')->nullable();
            $table->json('opening_hours_season')->nullable();
            $table->json('out_of_season')->nullable();
            $table->json('opening_hours_out_of_season')->nullable();
            $table->boolean('is_registration_advanced')->default(false);
            $table->string('comment_hu')->nullable();
            $table->string('comment_en')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opening_hours');
    }
};
