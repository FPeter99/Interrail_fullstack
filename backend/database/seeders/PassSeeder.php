<?php

namespace Database\Seeders;

use App\Models\Pass;
use App\Models\PriceCategory;
use Illuminate\Database\Seeder;

class PassSeeder extends Seeder
{
    public function run(): void
    {
        $categories = PriceCategory::pluck('id', 'code');

        // Exact pricing data from prices.xlsx
        // [category, validity_type, travel_days, validity_months, adult_1, senior_1, youth_1, adult_2, senior_2, youth_2, twin_1, twin_2]
        $rows = [
            // Global - flex
            ['global', 'flex', 4, 1, 367, 330, 275, 283, 255, 212, null, null],
            ['global', 'flex', 5, 1, 413, 371, 309, 318, 286, 239, null, null],
            ['global', 'flex', 7, 1, 495, 445, 371, 381, 343, 286, null, null],
            ['global', 'flex', 10, 2, 581, 522, 435, 447, 402, 335, null, null],
            ['global', 'flex', 15, 2, 718, 646, 538, 553, 498, 415, null, null],
            // Global - continuous
            ['global', 'continuous', 15, null, 618, 556, 463, 476, 428, 357, null, null],
            ['global', 'continuous', 22, null, 761, 684, 570, 586, 527, 440, null, null],
            ['global', 'continuous', 30, null, 904, 813, 678, 696, 626, 522, null, null],
            ['global', 'continuous', 60, null, 1073, 965, 804, 826, 743, 620, null, null],
            ['global', 'continuous', 90, null, 1242, 1117, 931, 956, 860, 717, null, null],

            // Category A
            ['A', 'flex', 3, 1, 283, 254, 212, 218, 196, 164, null, null],
            ['A', 'flex', 4, 1, 321, 288, 240, 247, 222, 185, null, null],
            ['A', 'flex', 5, 1, 354, 318, 265, 273, 246, 205, null, null],
            ['A', 'flex', 6, 1, 386, 347, 289, 297, 268, 223, null, null],
            ['A', 'flex', 8, 1, 438, 394, 328, 337, 302, 253, null, null],

            // Category B
            ['B', 'flex', 3, 1, 250, 225, 187, 193, 174, 145, null, null],
            ['B', 'flex', 4, 1, 289, 260, 216, 223, 201, 167, null, null],
            ['B', 'flex', 5, 1, 325, 292, 243, 250, 226, 188, null, null],
            ['B', 'flex', 6, 1, 356, 320, 267, 274, 247, 206, null, null],
            ['B', 'flex', 8, 1, 413, 371, 309, 318, 287, 239, null, null],

            // Category C
            ['C', 'flex', 1, 1, 113, 101, 84, 87, 78, 65, null, null],
            ['C', 'flex', 2, 1, 171, 153, 128, 132, 118, 99, null, null],
            ['C', 'flex', 3, 1, 214, 192, 160, 165, 149, 124, null, null],
            ['C', 'flex', 4, 1, 254, 228, 190, 196, 177, 147, null, null],
            ['C', 'flex', 5, 1, 289, 260, 216, 223, 201, 167, null, null],
            ['C', 'flex', 6, 1, 321, 288, 240, 247, 222, 185, null, null],
            ['C', 'flex', 7, 1, 351, 315, 263, 270, 243, 203, null, null],
            ['C', 'flex', 8, 1, 379, 341, 284, 292, 263, 219, null, null],

            // Category D
            ['D', 'flex', 3, 1, 178, 160, 133, 137, 123, 103, null, null],
            ['D', 'flex', 4, 1, 214, 192, 160, 165, 149, 124, null, null],
            ['D', 'flex', 5, 1, 248, 223, 186, 191, 173, 143, null, null],
            ['D', 'flex', 6, 1, 280, 252, 210, 216, 194, 162, null, null],
            ['D', 'flex', 8, 1, 336, 302, 252, 259, 233, 194, null, null],

            // Category E
            ['E', 'flex', 3, 1, 136, 122, 102, 105, 94, 79, null, null],
            ['E', 'flex', 4, 1, 167, 150, 125, 129, 117, 97, null, null],
            ['E', 'flex', 5, 1, 197, 177, 147, 152, 137, 114, null, null],
            ['E', 'flex', 6, 1, 227, 204, 170, 175, 158, 131, null, null],
            ['E', 'flex', 8, 1, 280, 252, 210, 216, 194, 162, null, null],

            // Category F
            ['F', 'flex', 3, 1, 87, 78, 65, 67, 60, 50, null, null],
            ['F', 'flex', 4, 1, 109, 98, 81, 84, 76, 63, null, null],
            ['F', 'flex', 5, 1, 130, 117, 97, 100, 91, 75, null, null],
            ['F', 'flex', 6, 1, 153, 137, 114, 118, 107, 89, null, null],
            ['F', 'flex', 8, 1, 195, 175, 146, 150, 135, 113, null, null],

            // Category G (Germany - no Senior, has Twin)
            ['G', 'flex', 3, 1, 299, null, 224, 223, null, 167, 508, 380],
            ['G', 'flex', 4, 1, 339, null, 254, 254, null, 191, 576, 432],
            ['G', 'flex', 5, 1, 375, null, 281, 281, null, 211, 638, 478],
            ['G', 'flex', 7, 1, 436, null, 327, 326, null, 245, 742, 554],
            ['G', 'flex', 10, 1, 509, null, 382, 407, null, 305, 866, 692],
            ['G', 'flex', 15, 1, 649, null, 487, 507, null, 380, 1102, 862],
        ];

        $variantMap = [
            4 => ['age_group' => 'adult', 'travel_class' => 1],
            5 => ['age_group' => 'senior', 'travel_class' => 1],
            6 => ['age_group' => 'youth', 'travel_class' => 1],
            7 => ['age_group' => 'adult', 'travel_class' => 2],
            8 => ['age_group' => 'senior', 'travel_class' => 2],
            9 => ['age_group' => 'youth', 'travel_class' => 2],
            10 => ['age_group' => 'twin', 'travel_class' => 1],
            11 => ['age_group' => 'twin', 'travel_class' => 2],
        ];

        foreach ($rows as $row) {
            $categoryId = $categories[$row[0]];
            $validityType = $row[1];
            $travelDays = $row[2];
            $validityMonths = $row[3];

            foreach ($variantMap as $colIndex => $meta) {
                $price = $row[$colIndex];
                if ($price === null) {
                    continue;
                }

                Pass::updateOrCreate(
                    [
                        'price_category_id' => $categoryId,
                        'validity_type' => $validityType,
                        'travel_days' => $travelDays,
                        'validity_months' => $validityMonths,
                        'travel_class' => $meta['travel_class'],
                        'age_group' => $meta['age_group'],
                    ],
                    [
                        'price' => $price,
                    ]
                );
            }
        }
    }
}
