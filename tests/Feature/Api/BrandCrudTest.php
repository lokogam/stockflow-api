<?php

namespace Tests\Feature\Api;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_non_existing_brand_returns_json_404_message(): void
    {
        $response = $this->get('/api/brands/999999');

        $response->assertStatus(404)
            ->assertHeader('content-type', 'application/json')
            ->assertJsonPath('message', 'Recurso no encontrado.');
    }

    public function test_brand_can_be_created(): void
    {
        $payload = [
            'name' => 'Sony',
            'reference' => 'SON-001',
        ];

        $response = $this->postJson('/api/brands', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Sony')
            ->assertJsonPath('data.reference', 'SON-001');

        $this->assertDatabaseHas('brands', $payload);
    }

    public function test_brand_cannot_be_deleted_when_has_products(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Logitech',
            'reference' => 'LOG-100',
        ]);

        Product::query()->create([
            'name' => 'Mouse M170',
            'unit_of_measure' => 'Unidad',
            'observations' => 'Mouse inalambrico.',
            'brand_id' => $brand->id,
            'inventory_quantity' => 8,
        ]);

        $response = $this->deleteJson("/api/brands/{$brand->id}");

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['brand']);

        $this->assertDatabaseHas('brands', ['id' => $brand->id]);
    }

    public function test_brand_can_be_deleted_after_deleting_related_products(): void
    {
        $brand = Brand::query()->create([
            'name' => 'HP',
            'reference' => 'HP-100',
        ]);

        $product = Product::query()->create([
            'name' => 'Cartucho 667',
            'unit_of_measure' => 'Caja',
            'observations' => 'Caja de 6 unidades.',
            'brand_id' => $brand->id,
            'inventory_quantity' => 4,
        ]);

        $deleteProduct = $this->deleteJson("/api/products/{$product->id}");
        $deleteProduct->assertNoContent();

        $deleteBrand = $this->deleteJson("/api/brands/{$brand->id}");
        $deleteBrand->assertNoContent();

        $this->assertSoftDeleted('brands', ['id' => $brand->id]);
    }

    public function test_soft_deleted_brand_can_be_restored(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Sony',
            'reference' => 'SON-900',
        ]);

        $this->deleteJson("/api/brands/{$brand->id}")->assertNoContent();

        $restore = $this->postJson("/api/brands/{$brand->id}/restore");

        $restore->assertOk()
            ->assertJsonPath('data.id', $brand->id)
            ->assertJsonPath('data.deleted_at', null);

        $this->assertDatabaseHas('brands', [
            'id' => $brand->id,
            'deleted_at' => null,
        ]);
    }
}
