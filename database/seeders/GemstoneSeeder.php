<?php

namespace Database\Seeders;

use App\Models\BasicColor;
use App\Models\Certificate;
use App\Models\Clarity;
use App\Models\CutGrade;
use App\Models\Gemstone;
use App\Models\GemstoneCategory;
use App\Models\Location;
use App\Models\Origin;
use App\Models\SelectionType;
use App\Models\Shape;
use App\Models\Treatment;
use Illuminate\Database\Seeder;

class GemstoneSeeder extends Seeder
{
    public function run(): void
    {
        // ── Grab attribute IDs ────────────────────────────────────────────────
        $oval          = Shape::where('name', 'Oval')->first();
        $cushion       = Shape::where('name', 'Cushion')->first();
        $round         = Shape::where('name', 'Round')->first();

        $blue          = BasicColor::where('name', 'Blue')->first();
        $red           = BasicColor::where('name', 'Red')->first();
        $green         = BasicColor::where('name', 'Green')->first();
        $pink          = BasicColor::where('name', 'Pink')->first();

        $burma         = Origin::where('name', 'Burma (Myanmar)')->first();
        $ceylon        = Origin::where('name', 'Ceylon (Sri Lanka)')->first();
        $colombia      = Origin::where('name', 'Colombia')->first();
        $mozambique    = Origin::where('name', 'Mozambique')->first();

        $bangkok       = Location::where('name', 'Bangkok, Thailand')->first();
        $hongkong      = Location::where('name', 'Hong Kong')->first();

        $noHeat        = Treatment::where('name', 'No Heat')->first();
        $heatTreated   = Treatment::where('name', 'Heat Treated')->first();

        $grs           = Certificate::where('name', 'GRS')->first();
        $gia           = Certificate::where('name', 'GIA')->first();
        $gubelin       = Certificate::where('name', 'Gübelin')->first();

        $eyeClean      = Clarity::where('name', 'Eye Clean')->first();
        $loupeClean    = Clarity::where('name', 'Loupe Clean')->first();

        $excellent     = CutGrade::where('name', 'Excellent')->first();
        $veryGood      = CutGrade::where('name', 'Very Good')->first();

        $solitaire     = SelectionType::where('name', 'Solitaire')->first();
        $pair          = SelectionType::where('name', 'Pair')->first();

        // ── Categories ────────────────────────────────────────────────────────
        $burmeseSapphires = GemstoneCategory::where('name', 'Blue Sapphires')->first()
            ?? GemstoneCategory::whereRaw('LOWER(name) LIKE ?', ['%sapphire%'])->first();

        $burmaseRubies = GemstoneCategory::where('name', 'Burmese Rubies')->first()
            ?? GemstoneCategory::whereRaw('LOWER(name) LIKE ?', ['%rub%'])->first();

        $colombianEmeralds = GemstoneCategory::where('name', 'Colombian Emeralds')->first()
            ?? GemstoneCategory::whereRaw('LOWER(name) LIKE ?', ['%emer%'])->first();

        // ── Sample gemstones ──────────────────────────────────────────────────
        $gems = [
            // ─── Sapphires
            [
                'category_id'        => $burmeseSapphires?->id ?? 1,
                'shape_id'           => $oval?->id,
                'basic_color_id'     => $blue?->id,
                'origin_id'          => $burma?->id,
                'location_id'        => $bangkok?->id,
                'treatment_id'       => $noHeat?->id,
                'certificate_id'     => $grs?->id,
                'clarity_id'         => $eyeClean?->id,
                'cut_grade_id'       => $excellent?->id,
                'selection_type_id'  => $solitaire?->id,
                'title'              => 'Burma No-Heat Blue Sapphire — 5.32ct Oval',
                'sku'                => 'SAP-BM-001',
                'short_description'  => 'Magnificent unheated Burma blue sapphire with a deep royal blue colour. Certified by GRS.',
                'description'        => '<p>A stunning natural no-heat blue sapphire from Mogok, Burma. The stone displays a rich royal blue hue with excellent transparency. Accompanied by a GRS certificate confirming its Burma origin and unheated status.</p>',
                'gemologist_notes'   => 'Strong fluorescence, excellent proportions, high lustre. No indications of heating.',
                'status'             => 'published',
                'availability'       => 'available',
                'is_featured'        => true,
                'is_new_arrival'     => true,
                'is_investment_stone' => true,
                'price'              => 28500.00,
                'carat_weight'       => 5.32,
                'dimensions'         => '10.8 x 8.6 x 6.1 mm',
                'certificate_number' => 'GRS2024-001234',
                'meta_title'         => '5.32ct Burma No-Heat Blue Sapphire | Gemstone Catalogue',
                'meta_description'   => 'Natural unheated Burma blue sapphire 5.32ct oval cut. GRS certified. Investment grade stone.',
            ],
            [
                'category_id'        => $burmeseSapphires?->id ?? 1,
                'shape_id'           => $cushion?->id,
                'basic_color_id'     => $blue?->id,
                'origin_id'          => $ceylon?->id,
                'location_id'        => $bangkok?->id,
                'treatment_id'       => $heatTreated?->id,
                'certificate_id'     => $gia?->id,
                'clarity_id'         => $eyeClean?->id,
                'cut_grade_id'       => $veryGood?->id,
                'selection_type_id'  => $pair?->id,
                'title'              => 'Ceylon Blue Sapphire Pair — 3.84ct Cushion Cut',
                'sku'                => 'SAP-CY-002',
                'short_description'  => 'Matched pair of Ceylon blue sapphires with excellent uniformity of colour and cut.',
                'description'        => '<p>A perfectly matched pair of natural Ceylon blue sapphires. Both stones exhibit a medium-vivid blue colour with excellent transparency. GIA certified pair, heat treated to enhance colour.</p>',
                'gemologist_notes'   => 'Excellent colour uniformity. Minor heat indication. Clean to eye.',
                'status'             => 'published',
                'availability'       => 'available',
                'is_featured'        => false,
                'is_new_arrival'     => true,
                'is_investment_stone' => false,
                'price'              => 9200.00,
                'carat_weight'       => 3.84,
                'dimensions'         => '8.2 x 7.1 x 4.8 mm each',
                'certificate_number' => 'GIA-2024-5566778',
                'meta_title'         => '3.84ct Ceylon Blue Sapphire Pair | Gemstone Catalogue',
                'meta_description'   => 'Matched pair of natural Ceylon heat-treated blue sapphires. GIA certified.',
            ],
            // ─── Rubies
            [
                'category_id'        => $burmaseRubies?->id ?? 2,
                'shape_id'           => $oval?->id,
                'basic_color_id'     => $red?->id,
                'origin_id'          => $burma?->id,
                'location_id'        => $hongkong?->id,
                'treatment_id'       => $noHeat?->id,
                'certificate_id'     => $gubelin?->id,
                'clarity_id'         => $loupeClean?->id,
                'cut_grade_id'       => $excellent?->id,
                'selection_type_id'  => $solitaire?->id,
                'title'              => 'Pigeon Blood Burma Ruby — 2.87ct Oval',
                'sku'                => 'RUB-BM-001',
                'short_description'  => 'Exceptional pigeon blood Burma ruby. Unheated, Gübelin certified. Museum quality.',
                'description'        => '<p>A world-class natural pigeon blood ruby from Mogok, Burma. The colour is an intense, vivid red with a slight bluish tinge — the hallmark of the finest Burma stones. Accompanied by a Gübelin laboratory report confirming Burma origin, pigeon blood colour, and no evidence of heating.</p>',
                'gemologist_notes'   => 'Exceptional saturation. Strong red fluorescence. No heat indicators whatsoever. Exceptional transparency for size.',
                'status'             => 'published',
                'availability'       => 'available',
                'is_featured'        => true,
                'is_new_arrival'     => false,
                'is_investment_stone' => true,
                'price'              => 187500.00,
                'carat_weight'       => 2.87,
                'dimensions'         => '8.9 x 7.2 x 4.6 mm',
                'certificate_number' => 'GUB-2023-42187',
                'meta_title'         => '2.87ct Pigeon Blood Burma Ruby No-Heat | Gemstone Catalogue',
                'meta_description'   => 'Rare pigeon blood Burma ruby 2.87ct, unheated, Gübelin certified. Investment grade.',
            ],
            [
                'category_id'        => $burmaseRubies?->id ?? 2,
                'shape_id'           => $oval?->id,
                'basic_color_id'     => $red?->id,
                'origin_id'          => $mozambique?->id,
                'location_id'        => $bangkok?->id,
                'treatment_id'       => $heatTreated?->id,
                'certificate_id'     => $grs?->id,
                'clarity_id'         => $eyeClean?->id,
                'cut_grade_id'       => $veryGood?->id,
                'selection_type_id'  => $solitaire?->id,
                'title'              => 'Mozambique Ruby — 3.54ct Vivid Red Oval',
                'sku'                => 'RUB-MZ-001',
                'short_description'  => 'Vivid red natural ruby from Mozambique. Heat treated to enhance colour. GRS certified.',
                'description'        => '<p>A beautiful natural ruby from Mozambique with a vivid red colour. The stone has been gently heat treated to improve its saturation. GRS certified.</p>',
                'gemologist_notes'   => 'Vivid red colour. Minor silk inclusions visible under magnification. Eye clean.',
                'status'             => 'published',
                'availability'       => 'reserved',
                'is_featured'        => false,
                'is_new_arrival'     => false,
                'is_investment_stone' => false,
                'price'              => 31200.00,
                'carat_weight'       => 3.54,
                'dimensions'         => '9.6 x 7.8 x 5.2 mm',
                'certificate_number' => 'GRS2023-998877',
                'meta_title'         => '3.54ct Mozambique Ruby GRS Certified | Gemstone Catalogue',
                'meta_description'   => 'Natural Mozambique ruby 3.54ct oval, heat treated, GRS certified.',
            ],
            // ─── Emeralds
            [
                'category_id'        => $colombianEmeralds?->id ?? 3,
                'shape_id'           => $cushion?->id,
                'basic_color_id'     => $green?->id,
                'origin_id'          => $colombia?->id,
                'location_id'        => $bangkok?->id,
                'certificate_id'     => $grs?->id,
                'clarity_id'         => $eyeClean?->id,
                'cut_grade_id'       => $veryGood?->id,
                'selection_type_id'  => $solitaire?->id,
                'title'              => 'Colombian Emerald — 4.12ct Vivid Green Cushion',
                'sku'                => 'EME-CO-001',
                'short_description'  => 'Intensely saturated Colombian emerald with minor oiling. GRS certified.',
                'description'        => '<p>A spectacular natural emerald from Muzo, Colombia. The stone displays the characteristic warm, vivid green colour unique to Colombian emeralds. Minor clarity enhancement (oiling) as is standard for the species.</p>',
                'gemologist_notes'   => 'Classic Colombian hue. Minor surface-reaching fissures, clarity enhanced with oil.',
                'status'             => 'published',
                'availability'       => 'available',
                'is_featured'        => true,
                'is_new_arrival'     => true,
                'is_investment_stone' => true,
                'price'              => 52000.00,
                'carat_weight'       => 4.12,
                'dimensions'         => '10.2 x 9.1 x 6.8 mm',
                'certificate_number' => 'GRS2024-556677',
                'meta_title'         => '4.12ct Colombian Emerald Vivid Green | Gemstone Catalogue',
                'meta_description'   => 'Natural Colombian emerald 4.12ct cushion cut, GRS certified, vivid green.',
            ],
            // ─── Draft / Incomplete gem (for dashboard stats demo)
            [
                'category_id'        => $burmeseSapphires?->id ?? 1,
                'shape_id'           => $round?->id,
                'basic_color_id'     => $pink?->id,
                'title'              => 'Untitled Pink Sapphire — Draft',
                'sku'                => 'SAP-PK-DRAFT',
                'status'             => 'draft',
                'availability'       => 'available',
                'is_featured'        => false,
                'is_new_arrival'     => false,
                'is_investment_stone' => false,
                'price'              => null,
                'carat_weight'       => 1.85,
            ],
        ];

        foreach ($gems as $data) {
            Gemstone::firstOrCreate(['sku' => $data['sku']], $data);
        }

        $this->command->info('✅  ' . count($gems) . ' sample gemstones seeded.');
    }
}
