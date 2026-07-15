<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class AdminProductHierarchyViewTest extends TestCase
{
    public function test_products_render_in_main_category_subcategory_product_order(): void
    {
        $admin = new User([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => User::ROLE_SUPER_ADMIN,
            'account_status' => User::STATUS_ACTIVE,
        ]);
        $admin->id = 1;

        $fashion = $this->category(10, 'Fashion', 'fashion');
        $shirts = $this->category(11, 'Shirts', 'fashion/shirts');
        $whiteShirt = $this->product(20, 'White Shirt', 'WHITE-SHIRT');
        $shirts->setRelation('products', collect([$whiteShirt]));

        $electronics = $this->category(12, 'Electronics', 'electronics');
        $mobiles = $this->category(13, 'Mobiles', 'electronics/mobiles');
        $smartphone = $this->product(21, 'Smartphone', 'PHONE-01');
        $mobiles->setRelation('products', collect([$smartphone]));

        $this->actingAs($admin)
            ->view('admin.products.index', [
                'productGroups' => collect([
                    ['main' => $fashion, 'root_slug' => 'fashion', 'subcategories' => collect([$shirts])],
                    ['main' => $electronics, 'root_slug' => 'electronics', 'subcategories' => collect([$mobiles])],
                ]),
                'adminProductNavigation' => collect([
                    ['main' => $fashion, 'root_slug' => 'fashion', 'subcategories' => collect([$shirts])],
                    ['main' => $electronics, 'root_slug' => 'electronics', 'subcategories' => collect([$mobiles])],
                ]),
                'search' => '',
                'errors' => new ViewErrorBag,
            ])
            ->assertSeeInOrder(['Fashion', 'Shirts', 'White Shirt', 'Electronics', 'Mobiles', 'Smartphone'])
            ->assertSee('adminProductsToggle', false)
            ->assertSee('#product-category-10', false)
            ->assertSee('#product-subcategory-11', false)
            ->assertSee(route('admin.products.edit', $whiteShirt), false)
            ->assertSee(route('admin.products.edit', $smartphone), false);
    }

    private function category(int $id, string $name, string $slug): Category
    {
        $category = new Category([
            'name' => $name,
            'slug' => $slug,
            'status' => Category::STATUS_ACTIVE,
        ]);
        $category->id = $id;

        return $category;
    }

    private function product(int $id, string $name, string $sku): Product
    {
        $product = new Product([
            'product_name' => $name,
            'slug' => str($name)->slug()->toString(),
            'sku' => $sku,
            'price' => 599,
            'quantity' => 10,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $product->id = $id;
        $product->setRelation('images', collect());

        return $product;
    }
}
