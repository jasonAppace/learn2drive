<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('availability_time_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('availability_id');
            $table->time('time_slot');
            $table->timestamps();

            $table->foreign('availability_id')->references('id')->on('availabilities')->onDelete('cascade');

            $table->unique(['availability_id', 'time_slot']); // No duplicate time slots per availability
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('availability_time_slots');
    }
};
