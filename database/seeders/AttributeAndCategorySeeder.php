<?php

namespace Database\Seeders;

use App\Models\BasicColor;
use App\Models\Certificate;
use App\Models\Clarity;
use App\Models\CutGrade;
use App\Models\GemstoneCategory;
use App\Models\Location;
use App\Models\Origin;
use App\Models\SelectionType;
use App\Models\Shape;
use App\Models\TradeColor;
use App\Models\Treatment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AttributeAndCategorySeeder extends Seeder
{
    public function run(): void
    {
        // ── Categories ────────────────────────────────────────────────────────
        $roots = [
            ['name' => 'Sapphire',    'sort_order' => 1],
            ['name' => 'Ruby',        'sort_order' => 2],
            ['name' => 'Emerald',     'sort_order' => 3],
            ['name' => 'Spinel',      'sort_order' => 4],
            ['name' => 'Tourmaline',  'sort_order' => 5],
            ['name' => 'Garnet',      'sort_order' => 6],
            ['name' => 'Tanzanite',   'sort_order' => 7],
            ['name' => 'Zircon',      'sort_order' => 8],
        ];

        foreach ($roots as $cat) {
            GemstoneCategory::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                array_merge($cat, ['is_active' => true, 'parent_id' => null])
            );
        }

        // ── Shapes ────────────────────────────────────────────────────────────
        $shapes = [
            'Oval', 'Round', 'Cushion', 'Pear', 'Emerald Cut',
            'Octagon', 'Radiant', 'Heart', 'Marquise', 'Trillion',
            'Rectangular', 'Square', 'Cabochon', 'Briolette',
        ];

        foreach ($shapes as $i => $name) {
            Shape::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name), 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // ── Basic Colors ──────────────────────────────────────────────────────
        $basicColors = [
            ['name' => 'Blue',    'hex_code' => '#1e40af'],
            ['name' => 'Red',     'hex_code' => '#dc2626'],
            ['name' => 'Green',   'hex_code' => '#16a34a'],
            ['name' => 'Pink',    'hex_code' => '#ec4899'],
            ['name' => 'Yellow',  'hex_code' => '#eab308'],
            ['name' => 'Purple',  'hex_code' => '#9333ea'],
            ['name' => 'Orange',  'hex_code' => '#f97316'],
            ['name' => 'White',   'hex_code' => '#f8fafc'],
            ['name' => 'Black',   'hex_code' => '#0f172a'],
            ['name' => 'Brown',   'hex_code' => '#92400e'],
            ['name' => 'Gray',    'hex_code' => '#6b7280'],
        ];

        foreach ($basicColors as $i => $color) {
            BasicColor::firstOrCreate(
                ['name' => $color['name']],
                ['slug' => Str::slug($color['name']), 'hex_code' => $color['hex_code'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // ── Origins ───────────────────────────────────────────────────────────
        $origins = [
            ['name' => 'Burma (Myanmar)', 'country_code' => 'MM'],
            ['name' => 'Sri Lanka',       'country_code' => 'LK'],
            ['name' => 'Mozambique',      'country_code' => 'MZ'],
            ['name' => 'Tanzania',        'country_code' => 'TZ'],
            ['name' => 'Madagascar',      'country_code' => 'MG'],
            ['name' => 'Zambia',          'country_code' => 'ZM'],
            ['name' => 'Colombia',        'country_code' => 'CO'],
            ['name' => 'Thailand',        'country_code' => 'TH'],
            ['name' => 'India',           'country_code' => 'IN'],
            ['name' => 'Afghanistan',     'country_code' => 'AF'],
            ['name' => 'Brazil',          'country_code' => 'BR'],
            ['name' => 'Cambodia',        'country_code' => 'KH'],
            ['name' => 'Australia',       'country_code' => 'AU'],
            ['name' => 'Russia',          'country_code' => 'RU'],
        ];

        foreach ($origins as $i => $origin) {
            Origin::firstOrCreate(
                ['name' => $origin['name']],
                ['slug' => Str::slug($origin['name']), 'country_code' => $origin['country_code'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // ── Treatments ────────────────────────────────────────────────────────
        $treatments = [
            ['name' => 'Untreated',     'short_code' => 'NH',   'description' => 'No heat or chemical treatment applied.'],
            ['name' => 'Heated',        'short_code' => 'H',    'description' => 'Heat treatment applied to enhance color or clarity.'],
            ['name' => 'Oiled',         'short_code' => 'FO',   'description' => 'Fracture filling with oil or resin (common in emeralds).'],
            ['name' => 'Irradiated',    'short_code' => 'IR',   'description' => 'Irradiation used to alter color.'],
            ['name' => 'Diffusion',     'short_code' => 'BE',   'description' => 'Beryllium or other element diffusion treatment.'],
            ['name' => 'Glass Filled',  'short_code' => 'GF',   'description' => 'Fractures filled with glass or lead glass.'],
            ['name' => 'Bleached',      'short_code' => 'B',    'description' => 'Chemical bleaching to lighten color.'],
        ];

        foreach ($treatments as $i => $treatment) {
            Treatment::firstOrCreate(
                ['name' => $treatment['name']],
                ['slug' => Str::slug($treatment['name']), 'short_code' => $treatment['short_code'], 'description' => $treatment['description'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // ── Certificates ──────────────────────────────────────────────────────
        $certificates = [
            ['name' => 'GIA',   'full_name' => 'Gemological Institute of America', 'website_url' => 'https://www.gia.edu'],
            ['name' => 'GRS',   'full_name' => 'GemResearch Swisslab',             'website_url' => 'https://www.gemresearch.ch'],
            ['name' => 'SSEF',  'full_name' => 'Swiss Gemmological Institute',     'website_url' => 'https://www.ssef.ch'],
            ['name' => 'Gübelin','full_name' => 'Gübelin Gem Lab',                 'website_url' => 'https://www.gubelingemlab.com'],
            ['name' => 'AGL',   'full_name' => 'American Gemological Laboratories','website_url' => 'https://www.aglgemlab.com'],
            ['name' => 'IGI',   'full_name' => 'International Gemological Institute','website_url' => 'https://www.igi.org'],
            ['name' => 'Lotus', 'full_name' => 'Lotus Gemology',                   'website_url' => 'https://lotusgemology.com'],
            ['name' => 'Gemmological Association', 'full_name' => 'Gemmological Association of Great Britain', 'website_url' => 'https://gem-a.com'],
        ];

        foreach ($certificates as $i => $cert) {
            Certificate::firstOrCreate(
                ['name' => $cert['name']],
                ['slug' => Str::slug($cert['name']), 'full_name' => $cert['full_name'], 'website_url' => $cert['website_url'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // ── Locations ─────────────────────────────────────────────────────────
        $locations = ['Bangkok', 'New York', 'Hong Kong', 'Colombo', 'Chanthaburi', 'Yangon'];
        foreach ($locations as $i => $name) {
            Location::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name), 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // ── Clarities ─────────────────────────────────────────────────────────
        $clarities = [
            ['name' => 'Eye Clean',           'short_code' => 'EC'],
            ['name' => 'Slightly Included',   'short_code' => 'SI'],
            ['name' => 'Moderately Included', 'short_code' => 'MI'],
            ['name' => 'Heavily Included',    'short_code' => 'HI'],
            ['name' => 'Lightly Included',    'short_code' => 'LI'],
        ];

        foreach ($clarities as $i => $cl) {
            Clarity::firstOrCreate(
                ['name' => $cl['name']],
                ['slug' => Str::slug($cl['name']), 'short_code' => $cl['short_code'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // ── Cut Grades ────────────────────────────────────────────────────────
        $cutGrades = ['Excellent', 'Very Good', 'Good', 'Fair', 'Poor'];
        foreach ($cutGrades as $i => $name) {
            CutGrade::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name), 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // ── Selection Types ───────────────────────────────────────────────────
        $selectionTypes = ['Single Stone', 'Matched Pair', 'Parcel', 'Lot', 'Set'];
        foreach ($selectionTypes as $i => $name) {
            SelectionType::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name), 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        $this->command->info('Categories and attributes seeded.');
    }
}
