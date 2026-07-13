<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name', 50);

            $table->string('email', 70)->unique();

            // Laravel stores a hashed password.
            $table->string('password', 255);

            $table->enum('role', [
                'customer',
                'super_admin',
            ])->default('customer');

            $table->string('phone_number', 20)->unique();

            $table->enum('account_status', [
                'active',
                'inactive',
            ])->default('active');
            $table->index('role');
            $table->index('account_status');
            $table->string('profile_image', 255)->nullable();

            $table->timestamp('email_verified_at')->nullable();

            $table->timestamp('last_login_at')->nullable();

            $table->rememberToken();

            $table->timestamps();

            $table->softDeletes();

         
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};