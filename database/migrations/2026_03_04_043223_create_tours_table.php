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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id')->nullable();
            $table->integer('destination_id')->nullable();
            $table->string('feature_image')->nullable();
            $table->string('title')->nullable();
            $table->string('price')->nullable();
            $table->string('label')->nullable();
            $table->text('content')->nullable();
            $table->string('youtube_thumbnail')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('min_people')->nullable();
            $table->string('max_people')->nullable();
            $table->string('advance_reservations')->nullable();
            $table->string('cancellation')->nullable();
            $table->string('duration')->nullable();
            $table->string('faq_title')->nullable();
            $table->text('address')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('state_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->string('zip_postal_code')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->tinyInteger('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};