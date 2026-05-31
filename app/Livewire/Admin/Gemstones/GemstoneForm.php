<?php

namespace App\Livewire\Admin\Gemstones;

use App\Models\BasicColor;
use App\Models\Certificate;
use App\Models\Clarity;
use App\Models\CutGrade;
use App\Models\Gemstone;
use App\Models\GemstoneCategory;
use App\Models\GemstoneMedia;
use App\Models\Location;
use App\Models\Origin;
use App\Models\SelectionType;
use App\Models\Shape;
use App\Models\TradeColor;
use App\Models\Treatment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class GemstoneForm extends Component
{
    use WithFileUploads;

    public ?Gemstone $gemstone = null;
    public bool $isEditing = false;
    public string $tab = 'basic';

    // ── Basic Info ────────────────────────────────────────────────────────────
    public string $title = '';
    public string $slug = '';
    public string $sku = '';
    public string $short_description = '';
    public string $description = '';
    public string $status = 'draft';
    public string $availability = 'available';
    public bool $is_featured = false;
    public bool $is_new_arrival = false;
    public bool $is_investment_stone = false;
    public ?int $category_id = null;

    // ── Pricing ───────────────────────────────────────────────────────────────
    public ?string $price = null;
    public ?string $carat_weight = null;
    public ?string $price_per_carat = null;
    public string $dimensions = '';

    // ── Gem Details ───────────────────────────────────────────────────────────
    public ?int $shape_id = null;
    public ?int $basic_color_id = null;
    public ?int $trade_color_id = null;
    public ?int $origin_id = null;
    public ?int $location_id = null;
    public ?int $treatment_id = null;
    public ?int $certificate_id = null;
    public string $certificate_number = '';
    public ?int $clarity_id = null;
    public ?int $cut_grade_id = null;
    public ?int $selection_type_id = null;
    public string $gemologist_notes = '';

    // ── SEO ───────────────────────────────────────────────────────────────────
    public string $meta_title = '';
    public string $meta_description = '';
    public string $canonical_url = '';

    // ── Media ─────────────────────────────────────────────────────────────────
    #[Validate(['mediaFiles.*' => 'image|max:8192'])]
    public array $mediaFiles = [];
    public $existingMedia = null;

    // ── Recommendations ───────────────────────────────────────────────────────
    public array $recommendedIds = [];
    public string $recommendationSearch = '';
    public array $recommendationResults = [];

    // ── Lookup tables ─────────────────────────────────────────────────────────
    public $categories;
    public $shapes;
    public $basicColors;
    public $tradeColors;
    public $origins;
    public $locations;
    public $treatments;
    public $certificates;
    public $clarities;
    public $cutGrades;
    public $selectionTypes;

    public function mount(?Gemstone $gemstone = null): void
    {
        if ($gemstone && $gemstone->exists) {
            $this->gemstone = $gemstone;
        }

        $this->isEditing = $this->gemstone !== null && $this->gemstone->exists;

        if ($this->isEditing) {
            $gemstone = $this->gemstone;
            $this->title              = $gemstone->title;
            $this->slug               = $gemstone->slug;
            $this->sku                = $gemstone->sku ?? '';
            $this->short_description  = $gemstone->short_description ?? '';
            $this->description        = $gemstone->description ?? '';
            $this->status             = $gemstone->status;
            $this->availability       = $gemstone->availability;
            $this->is_featured        = (bool) $gemstone->is_featured;
            $this->is_new_arrival     = (bool) $gemstone->is_new_arrival;
            $this->is_investment_stone = (bool) $gemstone->is_investment_stone;
            $this->category_id        = $gemstone->category_id;
            $this->price              = $gemstone->price !== null ? (string) $gemstone->price : '';
            $this->carat_weight       = $gemstone->carat_weight !== null ? (string) $gemstone->carat_weight : '';
            $this->price_per_carat    = $gemstone->price_per_carat !== null ? (string) $gemstone->price_per_carat : '';
            $this->dimensions         = $gemstone->dimensions ?? '';
            $this->shape_id           = $gemstone->shape_id;
            $this->basic_color_id     = $gemstone->basic_color_id;
            $this->trade_color_id     = $gemstone->trade_color_id;
            $this->origin_id          = $gemstone->origin_id;
            $this->location_id        = $gemstone->location_id;
            $this->treatment_id       = $gemstone->treatment_id;
            $this->certificate_id     = $gemstone->certificate_id;
            $this->certificate_number = $gemstone->certificate_number ?? '';
            $this->clarity_id         = $gemstone->clarity_id;
            $this->cut_grade_id       = $gemstone->cut_grade_id;
            $this->selection_type_id  = $gemstone->selection_type_id;
            $this->gemologist_notes   = $gemstone->gemologist_notes ?? '';
            $this->meta_title         = $gemstone->meta_title ?? '';
            $this->meta_description   = $gemstone->meta_description ?? '';
            $this->canonical_url      = $gemstone->canonical_url ?? '';
            $this->recommendedIds     = $gemstone->recommendations()->pluck('recommended_gemstone_id')->map(fn($id) => (string) $id)->toArray();
            $this->existingMedia      = $gemstone->media;
        }

        $this->loadLookups();
    }

    private function loadLookups(): void
    {
        $this->categories   = GemstoneCategory::orderBy('sort_order')->get();
        $this->shapes       = Shape::active()->ordered()->get();
        $this->basicColors  = BasicColor::active()->ordered()->get();
        $this->tradeColors  = TradeColor::active()->ordered()->get();
        $this->origins      = Origin::active()->ordered()->get();
        $this->locations    = Location::active()->ordered()->get();
        $this->treatments   = Treatment::active()->ordered()->get();
        $this->certificates = Certificate::active()->ordered()->get();
        $this->clarities    = Clarity::active()->ordered()->get();
        $this->cutGrades    = CutGrade::active()->ordered()->get();
        $this->selectionTypes = SelectionType::active()->ordered()->get();
    }

    // ── Live Calculations ─────────────────────────────────────────────────────

    public function updatedTitle(string $value): void
    {
        if (! $this->isEditing) {
            $this->slug = Str::slug($value);
        }
    }

    public function updatedPrice(): void
    {
        $this->recalcPricePerCarat();
    }

    public function updatedCaratWeight(): void
    {
        $this->recalcPricePerCarat();
    }

    private function recalcPricePerCarat(): void
    {
        $price  = (float) $this->price;
        $weight = (float) $this->carat_weight;

        if ($price > 0 && $weight > 0) {
            $this->price_per_carat = number_format($price / $weight, 2, '.', '');
        } else {
            $this->price_per_carat = '';
        }
    }

    public function updatedBasicColorId(): void
    {
        // Reset trade color when basic color changes
        $this->trade_color_id = null;
        $this->tradeColors = TradeColor::where('basic_color_id', $this->basic_color_id)->active()->ordered()->get();
    }

    // ── Recommendations ───────────────────────────────────────────────────────

    public function updatedRecommendationSearch(string $value): void
    {
        if (strlen($value) < 2) {
            $this->recommendationResults = [];
            return;
        }

        $excludeIds = array_map('intval', $this->recommendedIds);
        if ($this->isEditing) {
            $excludeIds[] = $this->gemstone->id;
        }

        $this->recommendationResults = Gemstone::where(function ($q) use ($value) {
                $q->where('title', 'like', '%' . $value . '%')
                  ->orWhere('sku', 'like', '%' . $value . '%');
            })
            ->whereNotIn('id', $excludeIds)
            ->limit(8)
            ->get(['id', 'title', 'sku', 'carat_weight'])
            ->toArray();
    }

    public function addRecommendation(int $id): void
    {
        if (! in_array((string) $id, $this->recommendedIds)) {
            $this->recommendedIds[] = (string) $id;
        }
        $this->recommendationSearch = '';
        $this->recommendationResults = [];
    }

    public function removeRecommendation(string $id): void
    {
        $this->recommendedIds = array_values(array_filter($this->recommendedIds, fn($r) => $r !== $id));
    }

    // ── Media ─────────────────────────────────────────────────────────────────

    public function uploadMedia(): void
    {
        $this->validateOnly('mediaFiles.*');

        if (! $this->gemstone || ! $this->gemstone->exists) {
            $this->addError('mediaFiles', 'Please save the gemstone before uploading images.');
            return;
        }

        $nextOrder = (int) $this->gemstone->media()->max('sort_order') + 1;
        $isFirst   = $this->gemstone->media()->count() === 0;

        foreach ($this->mediaFiles as $file) {
            $path = $file->store('gemstones/' . $this->gemstone->id . '/images', 'public');

            GemstoneMedia::create([
                'gemstone_id' => $this->gemstone->id,
                'type'        => 'image',
                'path'        => $path,
                'disk'        => 'public',
                'alt_text'    => $this->gemstone->title,
                'is_primary'  => $isFirst,
                'sort_order'  => $nextOrder++,
                'file_size'   => $file->getSize(),
                'mime_type'   => $file->getMimeType(),
            ]);

            $isFirst = false;
        }
        $this->mediaFiles    = [];
        $this->existingMedia = $this->gemstone->fresh()->media;
        $this->dispatch('toast', message: 'Images uploaded successfully.', type: 'success');
    }

    public function removeMedia(int $mediaId): void
    {
        $media = GemstoneMedia::find($mediaId);
        if (! $media || $media->gemstone_id !== $this->gemstone?->id) {
            return;
        }

        $wasPrimary = $media->is_primary;
        Storage::disk($media->disk ?? 'public')->delete($media->path);
        $media->delete();

        // If we removed the primary, promote the next one
        if ($wasPrimary) {
            $next = $this->gemstone->media()->first();
            $next?->update(['is_primary' => true]);
        }

        $this->existingMedia = $this->gemstone->fresh()->media;
    }

    public function setPrimaryMedia(int $mediaId): void
    {
        if (! $this->gemstone?->exists) return;

        $this->gemstone->media()->update(['is_primary' => false]);
        GemstoneMedia::where('id', $mediaId)
            ->where('gemstone_id', $this->gemstone->id)
            ->update(['is_primary' => true]);

        $this->existingMedia = $this->gemstone->fresh()->media;
    }

    public function updateAltText(int $mediaId, string $altText): void
    {
        GemstoneMedia::where('id', $mediaId)
            ->where('gemstone_id', $this->gemstone?->id)
            ->update(['alt_text' => $altText]);
    }

    // ── Save ──────────────────────────────────────────────────────────────────

    public function save(): void
    {
        $this->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:gemstones,slug,' . ($this->gemstone?->id ?? 'NULL'),
            'sku'              => 'required|string|max:100|unique:gemstones,sku,' . ($this->gemstone?->id ?? 'NULL'),
            'category_id'      => 'required|exists:gemstone_categories,id',
            'status'           => 'required|in:draft,published,archived',
            'availability'     => 'required|in:available,reserved,sold',
            'price'            => 'required|numeric|min:0',
            'carat_weight'     => 'required|numeric|gt:0',
            'meta_title'       => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
        ]);

        $data = [
            'title'               => $this->title,
            'slug'                => $this->slug ?: Str::slug($this->title),
            'sku'                 => $this->sku ?: null,
            'short_description'   => $this->short_description ?: null,
            'description'         => $this->description ?: null,
            'gemologist_notes'    => $this->gemologist_notes ?: null,
            'status'              => $this->status,
            'availability'        => $this->availability,
            'is_featured'         => $this->is_featured,
            'is_new_arrival'      => $this->is_new_arrival,
            'is_investment_stone' => $this->is_investment_stone,
            'category_id'         => $this->category_id ?: null,
            'price'               => $this->price ?: null,
            'carat_weight'        => $this->carat_weight ?: null,
            'dimensions'          => $this->dimensions ?: null,
            'shape_id'            => $this->shape_id ?: null,
            'basic_color_id'      => $this->basic_color_id ?: null,
            'trade_color_id'      => $this->trade_color_id ?: null,
            'origin_id'           => $this->origin_id ?: null,
            'location_id'         => $this->location_id ?: null,
            'treatment_id'        => $this->treatment_id ?: null,
            'certificate_id'      => $this->certificate_id ?: null,
            'certificate_number'  => $this->certificate_number ?: null,
            'clarity_id'          => $this->clarity_id ?: null,
            'cut_grade_id'        => $this->cut_grade_id ?: null,
            'selection_type_id'   => $this->selection_type_id ?: null,
            'meta_title'          => $this->meta_title ?: null,
            'meta_description'    => $this->meta_description ?: null,
            'canonical_url'       => $this->canonical_url ?: null,
        ];

        if ($this->isEditing) {
            $this->gemstone->update($data);
        } else {
            $this->gemstone = Gemstone::create($data);
            $this->isEditing = true;
            $this->existingMedia = collect();
        }

        // Sync recommendations
        $pivotData = collect($this->recommendedIds)->mapWithKeys(function ($id, $index) {
            return [(int) $id => ['sort_order' => $index]];
        })->toArray();
        $this->gemstone->recommendations()->sync($pivotData);

        // Re-read calculated fields
        $this->price_per_carat = $this->gemstone->fresh()->price_per_carat ?? '';

        $this->dispatch('toast', message: 'Gemstone saved successfully.', type: 'success');

        if (! request()->is('*/edit')) {
            $this->redirect(route('admin.gemstones.edit', $this->gemstone), navigate: true);
        }
    }

    public function render(): View
    {
        $recommendedGemstones = Gemstone::whereIn('id', $this->recommendedIds)
            ->get(['id', 'title', 'sku', 'carat_weight']);

        return view('livewire.admin.gemstones.gemstone-form', [
            'recommendedGemstones' => $recommendedGemstones,
            'filteredTradeColors'  => $this->basic_color_id
                ? $this->tradeColors->where('basic_color_id', $this->basic_color_id)
                : collect(),
        ]);
    }
}
