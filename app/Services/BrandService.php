<?php

namespace App\Services;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class BrandService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Brand::query()
            ->withCount('products')
            ->latest()
            ->paginate($perPage);
    }

    public function findOrFail(int $id): Brand
    {
        return Brand::query()
            ->withCount('products')
            ->findOrFail($id);
    }

    public function findWithTrashedOrFail(int $id): Brand
    {
        return Brand::query()
            ->withTrashed()
            ->withCount('products')
            ->findOrFail($id);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Brand
    {
        return Brand::query()->create($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Brand $brand, array $data): Brand
    {
        $brand->update($data);

        return $brand->refresh()->loadCount('products');
    }

    public function delete(Brand $brand): void
    {
        if ($brand->products()->exists()) {
            throw ValidationException::withMessages([
                'brand' => ['No se puede eliminar una marca con productos asociados.'],
            ]);
        }

        $brand->delete();
    }

    public function restore(int $id): Brand
    {
        $brand = $this->findWithTrashedOrFail($id);

        if ($brand->trashed()) {
            $brand->restore();
        }

        return $brand->refresh()->loadCount('products');
    }
}
