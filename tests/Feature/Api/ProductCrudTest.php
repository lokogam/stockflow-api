<?php

namespace Tests\Feature\Api;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_non_existing_product_returns_json_404_message(): void
    {
        $response = $this->get('/api/products/999999');

        $response->assertStatus(404)
            ->assertHeader('content-type', 'application/json')
            ->assertJsonPath('message', 'Recurso no encontrado.');
    }

    public function test_product_can_be_created(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Apple',
            'reference' => 'APP-200',
        ]);

        $payload = [
            'name' => 'iPhone 15',
            'unit_of_measure' => 'Unidad',
            'observations' => 'Equipo premium.',
            'brand_id' => $brand->id,
            'inventory_quantity' => 10,
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'iPhone 15')
            ->assertJsonPath('data.brand.id', $brand->id);

        $this->assertDatabaseHas('products', [
            'name' => 'iPhone 15',
            'brand_id' => $brand->id,
        ]);
    }

    public function test_product_can_be_deleted(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Xiaomi',
            'reference' => 'XIA-200',
        ]);

        $product = Product::query()->create([
            'name' => 'Redmi Note',
            'unit_of_measure' => 'Unidad',
            'observations' => 'Gama media.',
            'brand_id' => $brand->id,
            'inventory_quantity' => 6,
        ]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertNoContent();
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_soft_deleted_product_can_be_restored(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Samsung',
            'reference' => 'SAM-900',
        ]);

        $product = Product::query()->create([
            'name' => 'Galaxy A55',
            'unit_of_measure' => 'Unidad',
            'observations' => 'Equipo de prueba.',
            'brand_id' => $brand->id,
            'inventory_quantity' => 3,
        ]);

        $this->deleteJson("/api/products/{$product->id}")->assertNoContent();

        $restore = $this->postJson("/api/products/{$product->id}/restore");

        $restore->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.deleted_at', null);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'deleted_at' => null,
        ]);
    }
}
