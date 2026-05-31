<?php

namespace Database\Seeders;

use App\Models\GemstoneCategory;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // ── Top-level categories ───────────────────────────────────────────────
        $categories = [
            [
                'name'        => 'Rubies',
                'description' => 'Natural rubies from all origins including Burma, Mozambique and Madagascar.',
                'sort_order'  => 1,
                'children'    => ['Burmese Rubies', 'Mozambique Rubies', 'Madagascar Rubies'],
            ],
            [
                'name'        => 'Sapphires',
                'description' => 'Natural sapphires in all colors — blue, yellow, pink, padparadscha and more.',
                'sort_order'  => 2,
                'children'    => ['Blue Sapphires', 'Pink Sapphires', 'Yellow Sapphires', 'Padparadscha Sapphires', 'Fancy Sapphires'],
            ],
            [
                'name'        => 'Emeralds',
                'description' => 'Finest natural emeralds from Colombia, Zambia and Brazil.',
                'sort_order'  => 3,
                'children'    => ['Colombian Emeralds', 'Zambian Emeralds'],
            ],
            [
                'name'        => 'Alexandrite',
                'description' => 'Rare colour-change alexandrite from Russia, Brazil and Sri Lanka.',
                'sort_order'  => 4,
                'children'    => [],
            ],
            [
                'name'        => 'Spinel',
                'description' => 'Natural spinel in vivid reds, pinks, blues and oranges.',
                'sort_order'  => 5,
                'children'    => ['Red Spinel', 'Pink Spinel', 'Blue Spinel'],
            ],
            [
                'name'        => 'Paraíba Tourmaline',
                'description' => 'Neon-blue Paraíba tourmalines from Brazil, Mozambique and Nigeria.',
                'sort_order'  => 6,
                'children'    => [],
            ],
            [
                'name'        => 'Diamonds',
                'description' => 'White and fancy colour diamonds.',
                'sort_order'  => 7,
                'children'    => ['White Diamonds', 'Fancy Color Diamonds'],
            ],
            [
                'name'        => 'Other Gemstones',
                'description' => 'Other fine natural gemstones — garnet, tanzanite, aquamarine and more.',
                'sort_order'  => 8,
                'children'    => ['Garnet', 'Tanzanite', 'Aquamarine', 'Tsavorite', 'Demantoid'],
            ],
        ];

        foreach ($categories as $data) {
            $parent = GemstoneCategory::firstOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['description'],
                    'sort_order'  => $data['sort_order'],
                    'is_active'   => true,
                ]
            );

            foreach ($data['children'] as $i => $childName) {
                GemstoneCategory::firstOrCreate(
                    ['name' => $childName],
                    [
                        'parent_id'  => $parent->id,
                        'sort_order' => $i + 1,
                        'is_active'  => true,
                    ]
                );
            }
        }

        $this->command->info('✅  ' . GemstoneCategory::count() . ' gemstone categories seeded.');
    }
}
