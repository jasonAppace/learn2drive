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
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('email')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('dob')->nullable();
            $table->string('phone')->nullable();
            $table->string('license_number')->nullable();
            $table->date('license_expiry')->nullable();
            $table->string('issuing_authority')->nullable();
            $table->string('certification')->nullable();
            $table->string('experience_years')->nullable();
            $table->string('vehicle_type')->nullable();
            $table->string('specialization')->nullable();
            $table->string('service_area')->nullable();
            $table->string('operation_hours')->nullable();
            $table->text('packages_pricing')->nullable();
            $table->string('license')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('bank_info')->nullable();
            $table->string('password');
            $table->boolean('terms')->default(false);
            $table->timestamps();
        });

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
