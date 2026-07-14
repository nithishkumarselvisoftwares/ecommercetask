<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryOrderService
{
    private const CACHE_KEY = 'catalog:category-order';

    public function sort(Collection $categories): Collection
    {
        $positions = Cache::get(self::CACHE_KEY, []);

        return $categories->sort(function ($left, $right) use ($positions): int {
            $positionComparison = ($positions[$left->getKey()] ?? PHP_INT_MAX)
                <=> ($positions[$right->getKey()] ?? PHP_INT_MAX);

            return $positionComparison !== 0 ? $positionComparison : strcmp($left->slug, $right->slug);
        })->values();
    }

    public function position(int $categoryId): int
    {
        return Cache::get(self::CACHE_KEY, [])[$categoryId] ?? PHP_INT_MAX;
    }

    public function save(array $orderedIds): void
    {
        Cache::lock(self::CACHE_KEY.':lock', 5)->block(3, function () use ($orderedIds): void {
            $positions = Cache::get(self::CACHE_KEY, []);

            foreach (array_values($orderedIds) as $position => $id) {
                $positions[(int) $id] = $position;
            }

            Cache::forever(self::CACHE_KEY, $positions);
        });
    }
}
