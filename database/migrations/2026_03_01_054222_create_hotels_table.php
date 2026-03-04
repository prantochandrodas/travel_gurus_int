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
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->text('content')->nullable();
            $table->string('youtube_thumbnail')->nullable();
            $table->text('youtube_url')->nullable();
            $table->text('policy_title')->nullable();
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->text('address')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('state_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->string('zip_postal_code')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('room_type')->nullable();
            $table->string('guest_capability')->nullable();
            $table->string('bed_type')->nullable();
            $table->string('cancellation')->nullable();
            $table->string('advance_reservations')->nullable();
            $table->string('stay_requirements')->nullable();
            $table->string('hotel_price')->nullable();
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
        Schema::dropIfExists('hotels');
    }
};