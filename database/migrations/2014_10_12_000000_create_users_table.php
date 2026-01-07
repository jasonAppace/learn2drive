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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('user_name');
            $table->string('email')->unique();
            $table->string('f_name');
            $table->string('l_name');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('email_verification_expired_at')->nullable();
            $table->string('email_verification_otp')->nullable();
            $table->string('password');
            $table->string('image')->nullable();
            $table->text('address')->nullable();
            $table->date('dob')->nullable();
            $table->integer('age')->nullable();
            $table->string('city')->nullable();
            $table->integer('zip_code')->nullable();
            $table->integer('zone_code')->nullable();
            $table->string('res_phone')->nullable();
            $table->string('cell_phone')->nullable();
            $table->string('school')->nullable();
            $table->string('office')->nullable();
            $table->string('news_source')->nullable();
            $table->string('provider');
            $table->string('provider_id');
            $table->text('provider_token');
            $table->text('provider_refresh_token');
            $table->string('is_admin')->default(0);
            $table->string('device_token');
            $table->string('status')->default(1);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
