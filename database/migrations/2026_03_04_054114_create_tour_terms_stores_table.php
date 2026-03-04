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
        Schema::create('tour_terms_stores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tour_id');
            $table->unsignedBigInteger('tour_attribute_id');
            $table->unsignedBigInteger('tour_attribute_terms_id');
            $table->timestamps();
            $table->foreign('tour_id')
                ->references('id')
                ->on('tours')
                ->onDelete('cascade');
            $table->foreign('tour_attribute_id')
                ->references('id')
                ->on('tour_attributes')
                ->onDelete('cascade');
            $table->foreign('tour_attribute_terms_id')
                ->references('id')
                ->on('tour_attributes_terms')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_terms_stores');
    }
};