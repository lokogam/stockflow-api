<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $brands = [
            ['name' => 'Samsung', 'reference' => 'SAM-001'],
            ['name' => 'Xiaomi', 'reference' => 'XIA-002'],
            ['name' => 'Apple', 'reference' => 'APP-003'],
            ['name' => 'HP', 'reference' => 'HP-004'],
            ['name' => 'Logitech', 'reference' => 'LOG-005'],
        ];

        foreach ($brands as $brand) {
            Brand::query()->updateOrCreate(
                ['reference' => $brand['reference']],
                ['name' => $brand['name']]
            );
        }
    }
}
