<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brand\StoreBrandRequest;
use App\Http\Requests\Brand\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use App\Services\BrandService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BrandController extends Controller
{
    public function __construct(private readonly BrandService $brandService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->integer('per_page', 15);

        return BrandResource::collection($this->brandService->paginate($perPage));
    }

    public function store(StoreBrandRequest $request): JsonResponse
    {
        $brand = $this->brandService->create($request->validated());

        return (new BrandResource($brand))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Brand $brand): BrandResource
    {
        $loadedBrand = $this->brandService->findOrFail((int) $brand->id);

        return new BrandResource($loadedBrand);
    }

    public function update(UpdateBrandRequest $request, Brand $brand): BrandResource
    {
        $updatedBrand = $this->brandService->update($brand, $request->validated());

        return new BrandResource($updatedBrand);
    }

    public function destroy(Brand $brand): Response
    {
        $this->brandService->delete($brand);

        return response()->noContent();
    }

    public function restore(int $id): BrandResource
    {
        $restoredBrand = $this->brandService->restore($id);

        return new BrandResource($restoredBrand);
    }
}
