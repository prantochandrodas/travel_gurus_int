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
        Schema::create('hotel_terms_stores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('hotel_attribute_id');
            $table->unsignedBigInteger('hotel_attribute_terms_id');
            $table->timestamps();
            $table->foreign('hotel_id')
                ->references('id')
                ->on('hotels')
                ->onDelete('cascade');
            $table->foreign('hotel_attribute_id')
                ->references('id')
                ->on('hotel_attributes')
                ->onDelete('cascade');
            $table->foreign('hotel_attribute_terms_id')
                ->references('id')
                ->on('hotel_attributes_terms')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_terms_stores');
    }
};
