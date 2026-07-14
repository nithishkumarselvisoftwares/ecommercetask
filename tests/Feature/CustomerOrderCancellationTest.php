<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderStatusUpdatedNotification;
use Database\Seeders\OrderStatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CustomerOrderCancellationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('pdo_sqlite is not available in this PHP runtime.');
        }

        parent::setUp();
    }

    public function test_customer_cancellation_restores_stock_exactly_once(): void
    {
        Notification::fake();
        $this->seed(OrderStatusSeeder::class);
        $user = User::factory()->create();
        $address = $user->addresses()->create([
            'name' => 'Customer',
            'phone_number' => '+919876543210',
            'address_line_1' => '12 Market Road',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'pincode' => '600001',
        ]);
        $category = Category::query()->create([
            'name' => 'General',
            'slug' => 'general',
            'image' => 'categories/general.jpg',
            'image_url' => 'categories/general.jpg',
            'status' => Category::STATUS_ACTIVE,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->getKey(),
            'product_name' => 'Test product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'description' => 'Test product description',
            'price' => 100,
            'quantity' => 5,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $order = Order::query()->create([
            'order_number' => 'ORD-TEST-001',
            'user_id' => $user->getKey(),
            'address_id' => $address->getKey(),
            'subtotal' => 200,
            'shipping_charges' => 0,
            'tax_amount' => 0,
            'total_amount' => 200,
            'payment_method' => Order::PAYMENT_METHOD_COD,
            'payment_status' => Order::PAYMENT_STATUS_UNPAID,
            'order_status_id' => OrderStatus::PENDING,
        ]);
        foreach (range(1, 2) as $unit) {
            $order->descriptions()->create([
                'product_id' => $product->getKey(),
                'product_name' => $product->product_name,
                'product_sku' => $product->sku,
            ]);
        }

        $this->actingAs($user)->patch(route('orders.cancel', $order), [
            'cancellation_reason' => 'I ordered this product by mistake.',
        ])->assertRedirect(route('orders.show', $order));

        $this->assertSame(OrderStatus::CANCELLED, $order->fresh()->order_status_id);
        $this->assertSame(7, $product->fresh()->quantity);
        Notification::assertSentTo($user, OrderStatusUpdatedNotification::class);

        $this->actingAs($user)->patch(route('orders.cancel', $order), [
            'cancellation_reason' => 'Trying to cancel the order again.',
        ])->assertSessionHasErrors('cancellation_reason');

        $this->assertSame(7, $product->fresh()->quantity);
    }
}
