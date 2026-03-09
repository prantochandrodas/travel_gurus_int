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
        Schema::create('activities_term_stores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('activities_id');
            $table->unsignedBigInteger('attribute_id');
            $table->unsignedBigInteger('attribute_terms_id');
            $table->timestamps();
            $table->foreign('activities_id')
                ->references('id')
                ->on('activities')
                ->onDelete('cascade');
            $table->foreign('attribute_id')
                ->references('id')
                ->on('activities_attributes')
                ->onDelete('cascade');
            $table->foreign('attribute_terms_id')
                ->references('id')
                ->on('activities_attributes_terms')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities_term_stores');
    }
};
