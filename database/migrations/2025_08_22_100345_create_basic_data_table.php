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
        Schema::create('basic_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('company')->nullable();
            $table->string('oenologist')->nullable();
            $table->string('winery_hu')->nullable();
            $table->string('winery_en')->nullable();
            $table->integer('established')->nullable();
            $table->integer('annual_products')->nullable();
            $table->decimal('plantations_size')->nullable();
            $table->string('cultivation_certificate')->nullable();
            $table->string('introduction_hu')->nullable();
            $table->string('introduction_en')->nullable();
            $table->string('video_url')->nullable();
            $table->string('logo')->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable();
            $table->json('selected_wines')->nullable();
            $table->json('cultivation_methods')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('basic_data');
    }
};
