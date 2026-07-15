<?php

namespace Tests\Feature;

use App\Jobs\NotifyCustomersOfStockUpdate;
use App\Jobs\NotifyCustomersOfPriceDrop;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class AdminProductStockNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('pdo_sqlite is not available in this PHP runtime.');
        }

        parent::setUp();
    }

    public function test_admin_quantity_change_dispatches_stock_notification_job(): void
    {
        Queue::fake();
        [$admin, $product] = $this->adminAndProduct();

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), $this->payload($product, 25))
            ->assertRedirect(route('admin.products.index'));

        Queue::assertPushed(NotifyCustomersOfStockUpdate::class, fn (NotifyCustomersOfStockUpdate $job): bool =>
            $job->productId === $product->getKey()
            && $job->previousQuantity === 10
            && $job->currentQuantity === 25
        );
    }

    public function test_admin_edit_without_quantity_change_does_not_dispatch_stock_notification(): void
    {
        Queue::fake();
        [$admin, $product] = $this->adminAndProduct();
        $payload = $this->payload($product, 10);
        $payload['description'] = 'Updated description only.';

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), $payload)
            ->assertRedirect(route('admin.products.index'));

        Queue::assertNotPushed(NotifyCustomersOfStockUpdate::class);
    }

    public function test_admin_price_decrease_dispatches_price_drop_notification_job(): void
    {
        Queue::fake();
        [$admin, $product] = $this->adminAndProduct();

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), $this->payload($product, 10, 499))
            ->assertRedirect(route('admin.products.index'));

        Queue::assertPushed(NotifyCustomersOfPriceDrop::class, fn (NotifyCustomersOfPriceDrop $job): bool =>
            $job->productId === $product->getKey()
            && $job->previousPriceCents === 59900
            && $job->currentPriceCents === 49900
        );
    }

    public function test_admin_price_increase_does_not_dispatch_price_drop_notification(): void
    {
        Queue::fake();
        [$admin, $product] = $this->adminAndProduct();

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), $this->payload($product, 10, 699))
            ->assertRedirect(route('admin.products.index'));

        Queue::assertNotPushed(NotifyCustomersOfPriceDrop::class);
    }

    private function adminAndProduct(): array
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'account_status' => User::STATUS_ACTIVE,
        ]);
        $category = Category::query()->create([
            'name' => 'Shirts',
            'slug' => 'fashion/shirts',
            'image' => 'categories/shirts.png',
            'image_url' => '/storage/categories/shirts.png',
            'status' => Category::STATUS_ACTIVE,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->getKey(),
            'product_name' => 'White Shirt',
            'slug' => 'white-shirt',
            'sku' => 'WHITE-SHIRT',
            'description' => 'White shirt details.',
            'price' => 599,
            'quantity' => 10,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $product->images()->create(['image' => 'products/white-shirt.png']);

        return [$admin, $product];
    }

    private function payload(Product $product, int $quantity, int|float|null $price = null): array
    {
        return [
            'category_id' => $product->category_id,
            'product_name' => $product->product_name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'description' => $product->description,
            'price' => $price ?? $product->price,
            'quantity' => $quantity,
            'status' => Product::STATUS_ACTIVE,
        ];
    }
}
