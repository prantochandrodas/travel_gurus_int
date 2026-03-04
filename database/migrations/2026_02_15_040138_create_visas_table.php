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
        Schema::create('visas', function (Blueprint $table) {
            $table->id();
            $table->integer('visa_category_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('processing_time')->nullable();
            $table->string('maximum_stays')->nullable();
            $table->string('validity')->nullable();
            $table->string('visa_mode')->nullable();
            $table->string('cost_summary')->nullable();
            $table->string('title')->nullable();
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
        Schema::dropIfExists('visas');
    }
};