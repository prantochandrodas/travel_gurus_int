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
        Schema::create('transport_attributes_terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transport_attribute_id')->constrained('transports_attributes')->onDelete('cascade'); // parent attribute
            $table->string('name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_attributes_terms');
    }
};
