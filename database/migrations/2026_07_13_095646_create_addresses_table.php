<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('name', 100);

            $table->string('phone_number', 20);

            $table->string('secondary_phone_number', 20)
                ->nullable();

            $table->string('address_line_1', 255);

            $table->string('address_line_2', 255)
                ->nullable();

            $table->string('city', 100);

            $table->string('state', 100);

            $table->string('pincode', 20);

            $table->timestamps();

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};