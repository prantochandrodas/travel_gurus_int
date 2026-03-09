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
        Schema::create('transport_term_stores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transport_id');
            $table->unsignedBigInteger('transport_attribute_id');
            $table->unsignedBigInteger('transport_attribute_terms_id');
            $table->timestamps();
            $table->foreign('transport_id')
                ->references('id')
                ->on('transports')
                ->onDelete('cascade');
            $table->foreign('transport_attribute_id')
                ->references('id')
                ->on('transports_attributes')
                ->onDelete('cascade');
            $table->foreign('transport_attribute_terms_id')
                ->references('id')
                ->on('transport_attributes_terms')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_term_stores');
    }
};
