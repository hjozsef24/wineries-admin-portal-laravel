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
        Schema::create('statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('all_guests')->nullable();
            $table->integer('hungarian_guests')->nullable();
            $table->integer('foreign_guests')->nullable();
            $table->integer('guests_from_capital')->nullable();
            $table->integer('overnight_guests')->nullable();
            $table->integer('hungarian_overnight_guests')->nullable();
            $table->integer('foreign_overnight_guests')->nullable();
            $table->json('foreign_sending_markets')->nullable();
            $table->boolean('is_member_of_wine_route')->nullable();
            $table->string('wine_routes')->nullable();
            $table->string('other_wine_route')->nullable();
            $table->integer('domestic_sales')->nullable();
            $table->integer('foreign_sales')->nullable();
            $table->json('export_markets')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statistics');
    }
};
