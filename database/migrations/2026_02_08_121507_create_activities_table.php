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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('label')->nullable();
            $table->text('content')->nullable();
            $table->string('youtube_thumbnail')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('faq_title')->nullable();
            $table->string('include_title')->nullable();
            $table->string('excludes_title')->nullable();
            $table->string('highlights_title')->nullable();
            $table->string('feature_image')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
