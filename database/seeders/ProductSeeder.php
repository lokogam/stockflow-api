<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $products = [
            [
                'brand_reference' => 'SAM-001',
                'name' => 'Galaxy Buds 2',
                'unit_of_measure' => 'Unidad',
                'observations' => 'Audifonos inalambricos con cancelacion de ruido.',
                'inventory_quantity' => 35,
            ],
            [
                'brand_reference' => 'XIA-002',
                'name' => 'Redmi Note 13',
                'unit_of_measure' => 'Unidad',
                'observations' => 'Telefono de gama media con pantalla AMOLED.',
                'inventory_quantity' => 22,
            ],
            [
                'brand_reference' => 'APP-003',
                'name' => 'iPhone 15',
                'unit_of_measure' => 'Unidad',
                'observations' => 'Dispositivo premium con chip A16.',
                'inventory_quantity' => 12,
            ],
            [
                'brand_reference' => 'HP-004',
                'name' => 'Cartucho HP 667',
                'unit_of_measure' => 'Caja',
                'observations' => 'Caja por 6 unidades para impresoras compatibles.',
                'inventory_quantity' => 18,
            ],
            [
                'brand_reference' => 'LOG-005',
                'name' => 'Mouse MX Master 3S',
                'unit_of_measure' => 'Display',
                'observations' => 'Display para exhibicion con 4 unidades.',
                'inventory_quantity' => 9,
            ],
        ];

        foreach ($products as $item) {
            $brand = Brand::query()
                ->where('reference', $item['brand_reference'])
                ->first();

            if (! $brand) {
                continue;
            }

            Product::query()->updateOrCreate(
                [
                    'brand_id' => $brand->id,
                    'name' => $item['name'],
                ],
                [
                    'unit_of_measure' => $item['unit_of_measure'],
                    'observations' => $item['observations'],
                    'inventory_quantity' => $item['inventory_quantity'],
                ]
            );
        }
    }
}
