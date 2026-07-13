<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number', 50)->unique();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('address_id')
                ->constrained('addresses')
                ->restrictOnDelete();

            $table->decimal('subtotal', 12, 2);

            $table->decimal('shipping_charges', 12, 2)
                ->default(0);

            $table->decimal('tax_amount', 12, 2)
                ->default(0);

            $table->decimal('total_amount', 12, 2);

            $table->string('payment_method', 30)
                ->default('cod');

            $table->enum('payment_status', [
                'paid',
                'unpaid',
            ])->default('unpaid');

            $table->foreignId('order_status_id')
                ->constrained('order_statuses')
                ->restrictOnDelete();

            $table->text('cancellation_reason')
                ->nullable();

            $table->timestamp('cancelled_at')
                ->nullable();

            $table->timestamps();

            $table->softDeletes();

            $table->index([
                'user_id',
                'order_status_id',
            ]);

            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};