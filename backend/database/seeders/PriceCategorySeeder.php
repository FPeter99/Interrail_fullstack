<?php

namespace Database\Seeders;

use App\Models\PriceCategory;
use Illuminate\Database\Seeder;

class PriceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['code' => 'global', 'name' => 'Globális bérlet', 'area_type' => 'global'],
            ['code' => 'A', 'name' => 'A árkategória', 'area_type' => 'one_country'],
            ['code' => 'B', 'name' => 'B árkategória', 'area_type' => 'one_country'],
            ['code' => 'C', 'name' => 'C árkategória', 'area_type' => 'one_country'],
            ['code' => 'D', 'name' => 'D árkategória', 'area_type' => 'one_country'],
            ['code' => 'E', 'name' => 'E árkategória', 'area_type' => 'one_country'],
            ['code' => 'F', 'name' => 'F árkategória', 'area_type' => 'one_country'],
            ['code' => 'G', 'name' => 'G árkategória (Németország)', 'area_type' => 'one_country'],
        ];

        foreach ($categories as $category) {
            PriceCategory::updateOrCreate(
                ['code' => $category['code']],
                $category
            );
        }
    }
}
