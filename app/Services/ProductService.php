<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Product::query()
            ->with('brand')
            ->latest()
            ->paginate($perPage);
    }

    public function findOrFail(int $id): Product
    {
        return Product::query()
            ->with('brand')
            ->findOrFail($id);
    }

    public function findWithTrashedOrFail(int $id): Product
    {
        return Product::query()
            ->withTrashed()
            ->with('brand')
            ->findOrFail($id);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Product
    {
        return Product::query()->create($data)->load('brand');
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Product $product, array $data): Product
    {
        $product->update($data);

        return $product->refresh()->load('brand');
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    public function restore(int $id): Product
    {
        $product = $this->findWithTrashedOrFail($id);

        if ($product->trashed()) {
            $product->restore();
        }

        return $product->refresh()->load('brand');
    }
}
