<?php

namespace Database\Seeders;

use App\Models\BasicColor;
use App\Models\Certificate;
use App\Models\Clarity;
use App\Models\CutGrade;
use App\Models\Location;
use App\Models\Origin;
use App\Models\SelectionType;
use App\Models\Shape;
use App\Models\TradeColor;
use App\Models\Treatment;
use Illuminate\Database\Seeder;

class AttributeSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedShapes();
        $this->seedColors();
        $this->seedOrigins();
        $this->seedLocations();
        $this->seedTreatments();
        $this->seedCertificates();
        $this->seedClarities();
        $this->seedCutGrades();
        $this->seedSelectionTypes();

        $this->command->info('✅  All gemstone attributes seeded.');
    }

    private function seedShapes(): void
    {
        $shapes = [
            'Oval', 'Round', 'Cushion', 'Pear', 'Emerald Cut', 'Marquise',
            'Princess', 'Heart', 'Radiant', 'Trillion', 'Cabochon',
            'Antique Cushion', 'Old Mine Cut', 'Mixed Cut', 'Sugar Loaf', 'Drop',
        ];

        foreach ($shapes as $i => $name) {
            Shape::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }

    private function seedColors(): void
    {
        $colorMap = [
            ['name' => 'Blue',   'hex' => '#1a3a8f', 'trades' => ['Royal Blue', 'Cornflower Blue', 'Vivid Blue', 'Steel Blue', 'Ink Blue']],
            ['name' => 'Red',    'hex' => '#8b0000', 'trades' => ['Pigeon Blood', 'Blood Red', 'Vivid Red', 'Deep Red']],
            ['name' => 'Green',  'hex' => '#006400', 'trades' => ['Vivid Green', 'Forest Green', 'Bluish Green', 'Yellowish Green', 'Mint Green']],
            ['name' => 'Yellow', 'hex' => '#ffd700', 'trades' => ['Canary Yellow', 'Golden Yellow', 'Lemon Yellow']],
            ['name' => 'Pink',   'hex' => '#ff69b4', 'trades' => ['Hot Pink', 'Baby Pink', 'Salmon Pink', 'Rose Pink', 'Vivid Pink']],
            ['name' => 'Purple', 'hex' => '#800080', 'trades' => ['Violet Purple', 'Royal Purple', 'Grape']],
            ['name' => 'Orange', 'hex' => '#ff8c00', 'trades' => ['Padparadscha', 'Vivid Orange', 'Golden Orange']],
            ['name' => 'White',  'hex' => '#f5f5f5', 'trades' => ['D Colorless', 'White', 'Near Colorless']],
            ['name' => 'Black',  'hex' => '#1a1a1a', 'trades' => ['Jet Black', 'Dark']],
            ['name' => 'Brown',  'hex' => '#8b4513', 'trades' => ['Cognac', 'Champagne', 'Chocolate']],
            ['name' => 'Multicolor', 'hex' => null,  'trades' => ['Color-Change', 'Alexandrite Effect']],
        ];

        foreach ($colorMap as $i => $data) {
            $basic = BasicColor::firstOrCreate(
                ['name' => $data['name']],
                ['hex_code' => $data['hex'], 'sort_order' => $i + 1, 'is_active' => true]
            );

            foreach ($data['trades'] as $j => $tradeName) {
                TradeColor::firstOrCreate(
                    ['name' => $tradeName],
                    ['basic_color_id' => $basic->id, 'sort_order' => $j + 1, 'is_active' => true]
                );
            }
        }
    }

    private function seedOrigins(): void
    {
        $origins = [
            ['name' => 'Burma (Myanmar)',    'code' => 'MM'],
            ['name' => 'Ceylon (Sri Lanka)', 'code' => 'LK'],
            ['name' => 'Colombia',           'code' => 'CO'],
            ['name' => 'Kashmir',            'code' => null],  // Disputed region
            ['name' => 'Madagascar',         'code' => 'MG'],
            ['name' => 'Mozambique',         'code' => 'MZ'],
            ['name' => 'Zambia',             'code' => 'ZM'],
            ['name' => 'Brazil',             'code' => 'BR'],
            ['name' => 'Cambodia',           'code' => 'KH'],
            ['name' => 'Tanzania',           'code' => 'TZ'],
            ['name' => 'Afghanistan',        'code' => 'AF'],
            ['name' => 'Australia',          'code' => 'AU'],
            ['name' => 'India',              'code' => 'IN'],
            ['name' => 'Pakistan',           'code' => 'PK'],
            ['name' => 'Russia',             'code' => 'RU'],
            ['name' => 'Thailand',           'code' => 'TH'],
            ['name' => 'Vietnam',            'code' => 'VN'],
            ['name' => 'Kenya',              'code' => 'KE'],
            ['name' => 'Ethiopia',           'code' => 'ET'],
            ['name' => 'No Origin Stated',   'code' => null],
        ];

        foreach ($origins as $i => $data) {
            Origin::firstOrCreate(
                ['name' => $data['name']],
                ['country_code' => $data['code'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }

    private function seedLocations(): void
    {
        $locations = [
            'Bangkok, Thailand', 'Chanthaburi, Thailand', 'Hong Kong', 'Singapore',
            'New York, USA', 'London, UK', 'Geneva, Switzerland', 'Dubai, UAE',
            'Mumbai, India', 'Antwerp, Belgium', 'Colombo, Sri Lanka', 'Mogok, Myanmar',
        ];

        foreach ($locations as $i => $name) {
            Location::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }

    private function seedTreatments(): void
    {
        $treatments = [
            ['name' => 'No Heat', 'code' => 'NH', 'desc' => 'Unheated, untreated stone. No evidence of heat treatment.'],
            ['name' => 'Heat Treated', 'code' => 'H', 'desc' => 'Stone has been heat treated to improve colour and/or clarity.'],
            ['name' => 'Beryllium Treated', 'code' => 'BE', 'desc' => 'Beryllium diffusion treatment to alter colour.'],
            ['name' => 'Fracture Filled', 'code' => 'FF', 'desc' => 'Clarity enhancement via fracture filling.'],
            ['name' => 'Oiling / Resin', 'code' => 'OI', 'desc' => 'Clarity enhancement using oil or resin (common in emeralds).'],
            ['name' => 'Irradiated', 'code' => 'IR', 'desc' => 'Colour change via irradiation.'],
            ['name' => 'Coated', 'code' => 'CO', 'desc' => 'Surface coating applied to enhance colour or lustre.'],
            ['name' => 'Lattice Diffusion', 'code' => 'LD', 'desc' => 'Colour change via lattice diffusion.'],
            ['name' => 'Not Specified', 'code' => 'NS', 'desc' => 'Treatment status has not been specified.'],
        ];

        foreach ($treatments as $i => $data) {
            Treatment::firstOrCreate(
                ['name' => $data['name']],
                ['short_code' => $data['code'], 'description' => $data['desc'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }

    private function seedCertificates(): void
    {
        $labs = [
            ['name' => 'GRS', 'full' => 'GemResearch Swisslab', 'url' => 'https://www.gemresearch.ch'],
            ['name' => 'AGL', 'full' => 'American Gemological Laboratories', 'url' => 'https://www.aglgemlab.com'],
            ['name' => 'GIA', 'full' => 'Gemological Institute of America', 'url' => 'https://www.gia.edu'],
            ['name' => 'Gübelin', 'full' => 'Gübelin Gem Lab', 'url' => 'https://www.gubelingemlab.com'],
            ['name' => 'SSEF', 'full' => 'Swiss Gemmological Institute', 'url' => 'https://www.ssef.ch'],
            ['name' => 'IGI', 'full' => 'International Gemological Institute', 'url' => 'https://www.igiworldwide.com'],
            ['name' => 'Lotus Gemology', 'full' => 'Lotus Gemology', 'url' => 'https://lotusgemology.com'],
            ['name' => 'ICA GemLab', 'full' => 'ICA GemLab (Thailand)', 'url' => null],
            ['name' => 'Bellerophon', 'full' => 'Bellerophon Gemological Laboratory', 'url' => null],
            ['name' => 'No Certificate', 'full' => 'No laboratory certificate', 'url' => null],
        ];

        foreach ($labs as $i => $data) {
            Certificate::firstOrCreate(
                ['name' => $data['name']],
                ['full_name' => $data['full'], 'website_url' => $data['url'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }

    private function seedClarities(): void
    {
        $clarities = [
            ['name' => 'Loupe Clean',           'code' => 'LC'],
            ['name' => 'Eye Clean',             'code' => 'EC'],
            ['name' => 'Slightly Included (SI)', 'code' => 'SI'],
            ['name' => 'Moderately Included',   'code' => 'MI'],
            ['name' => 'Heavily Included',      'code' => 'HI'],
            ['name' => 'Type I Eye Clean',      'code' => 'T1'],
            ['name' => 'Type II Eye Clean',     'code' => 'T2'],
        ];

        foreach ($clarities as $i => $data) {
            Clarity::firstOrCreate(
                ['name' => $data['name']],
                ['short_code' => $data['code'], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }

    private function seedCutGrades(): void
    {
        $grades = ['Excellent', 'Very Good', 'Good', 'Fair', 'Poor'];

        foreach ($grades as $i => $name) {
            CutGrade::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }

    private function seedSelectionTypes(): void
    {
        $types = ['Solitaire', 'Pair', 'Lot', 'Parcel', 'Suite', 'Set'];

        foreach ($types as $i => $name) {
            SelectionType::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
