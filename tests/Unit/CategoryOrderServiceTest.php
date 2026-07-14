<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Services\CategoryOrderService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CategoryOrderServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Cache::forget('catalog:category-order');

        parent::tearDown();
    }

    public function test_saved_category_placement_is_applied_to_collections(): void
    {
        $first = new Category(['name' => 'First', 'slug' => 'first']);
        $first->id = 1;
        $second = new Category(['name' => 'Second', 'slug' => 'second']);
        $second->id = 2;
        $service = app(CategoryOrderService::class);

        $service->save([2, 1]);

        $this->assertSame([2, 1], $service->sort(collect([$first, $second]))->pluck('id')->all());
        $this->assertSame(0, $service->position(2));
        $this->assertSame(1, $service->position(1));
    }

    public function test_reordering_one_subset_preserves_other_saved_categories(): void
    {
        $service = app(CategoryOrderService::class);
        $service->save([10, 20]);
        $service->save([3, 2, 1]);

        $this->assertSame(0, $service->position(10));
        $this->assertSame(1, $service->position(20));
        $this->assertSame(0, $service->position(3));
        $this->assertSame(2, $service->position(1));
    }
}
