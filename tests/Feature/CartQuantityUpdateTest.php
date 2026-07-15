<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureProfileIsComplete;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartQuantityUpdateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('pdo_sqlite is not available in this PHP runtime.');
        }

        parent::setUp();
    }

    public function test_quantity_update_returns_live_cart_totals_as_json(): void
    {
        $this->withoutMiddleware(EnsureProfileIsComplete::class);

        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Shirts',
            'slug' => 'shirts',
            'image' => 'shirts.jpg',
            'image_url' => '/storage/shirts.jpg',
            'status' => Category::STATUS_ACTIVE,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->getKey(),
            'product_name' => 'White Shirt',
            'slug' => 'white-shirt',
            'sku' => 'SHIRT-WHITE',
            'description' => 'White shirt',
            'price' => 599,
            'quantity' => 10,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $cart = Cart::query()->create(['user_id' => $user->getKey()]);
        $cartItem = CartItem::query()->create([
            'user_id' => $user->getKey(),
            'cart_id' => $cart->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 2,
        ]);

        $this->actingAs($user)
            ->putJson(route('cart.update', $cartItem), ['quantity' => 3])
            ->assertOk()
            ->assertJson([
                'message' => 'Cart quantity updated.',
                'quantity' => 3,
                'item_total' => 1797,
                'subtotal' => 1797,
            ]);

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->getKey(),
            'quantity' => 3,
        ]);
    }
}
