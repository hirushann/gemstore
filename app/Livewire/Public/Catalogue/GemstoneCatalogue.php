<?php

namespace App\Livewire\Public\Catalogue;

use App\Models\Gemstone;
use App\Models\GemstoneCategory;
use App\Models\Shape;
use App\Models\BasicColor;
use App\Models\TradeColor;
use App\Models\Origin;
use App\Models\Location;
use App\Models\Treatment;
use App\Models\Certificate;
use App\Models\Clarity;
use App\Models\CutGrade;
use App\Models\SelectionType;
use App\Models\Currency;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.public')]
class GemstoneCatalogue extends Component
{
    use WithPagination;

    // ── Search & Core ────────────────────────────────────────────────────────
    #[Url] public string $search = '';
    #[Url] public string $sortBy = 'newest';

    // ── Arrays for multi-select filters ───────────────────────────────────────
    #[Url] public array $categories      = [];
    #[Url] public array $shapes          = [];
    #[Url] public array $basic_colors    = [];
    #[Url] public array $trade_colors    = [];
    #[Url] public array $origins         = [];
    #[Url] public array $locations       = [];
    #[Url] public array $treatments      = [];
    #[Url] public array $certificates    = [];
    #[Url] public array $clarities       = [];
    #[Url] public array $cut_grades      = [];
    #[Url] public array $selection_types = [];
    #[Url] public array $availability    = [];

    // ── Ranges ────────────────────────────────────────────────────────────────
    #[Url] public ?float $price_min = null;
    #[Url] public ?float $price_max = null;
    #[Url] public ?float $carat_min = null;
    #[Url] public ?float $carat_max = null;

    // ── Booleans ──────────────────────────────────────────────────────────────
    #[Url] public bool $is_featured         = false;
    #[Url] public bool $is_new_arrival      = false;
    #[Url] public bool $is_investment_stone = false;

    // ── Mobile Drawer ─────────────────────────────────────────────────────────
    public bool $showMobileFilters = false;

    // ── Lookup Data (loaded on mount) ─────────────────────────────────────────
    public array $lookups = [];

    // ── Currency ──────────────────────────────────────────────────────────────
    public Currency $currency;

    public function mount(): void
    {
        $this->currency = Currency::getDefault();

        // Load all active lookup values for the sidebar
        $this->lookups = [
            'categories'      => GemstoneCategory::active()->ordered()->get(['id', 'name']),
            'shapes'          => Shape::active()->orderBy('sort_order')->get(['id', 'name']),
            'basic_colors'    => BasicColor::active()->orderBy('sort_order')->get(['id', 'name', 'hex_code']),
            'trade_colors'    => TradeColor::active()->orderBy('sort_order')->get(['id', 'name']),
            'origins'         => Origin::active()->orderBy('sort_order')->get(['id', 'name']),
            'locations'       => Location::active()->orderBy('sort_order')->get(['id', 'name']),
            'treatments'      => Treatment::active()->orderBy('sort_order')->get(['id', 'name', 'short_code']),
            'certificates'    => Certificate::active()->orderBy('sort_order')->get(['id', 'name']),
            'clarities'       => Clarity::active()->orderBy('sort_order')->get(['id', 'name']),
            'cut_grades'      => CutGrade::active()->orderBy('sort_order')->get(['id', 'name']),
            'selection_types' => SelectionType::active()->orderBy('sort_order')->get(['id', 'name']),
        ];
    }

    public function updated($property): void
    {
        // Reset pagination if any filter changes
        if (in_array($property, ['search', 'sortBy']) || str_contains($property, '_')) {
            $this->resetPage();
        }
    }

    public function clearAllFilters(): void
    {
        $this->reset([
            'search', 'categories', 'shapes', 'basic_colors', 'trade_colors',
            'origins', 'locations', 'treatments', 'certificates', 'clarities',
            'cut_grades', 'selection_types', 'availability',
            'price_min', 'price_max', 'carat_min', 'carat_max',
            'is_featured', 'is_new_arrival', 'is_investment_stone',
        ]);
        $this->resetPage();
    }

    public function removeFilter(string $key, $value = null): void
    {
        if (is_array($this->$key)) {
            $this->$key = array_diff($this->$key, [$value]);
        } elseif (is_bool($this->$key)) {
            $this->$key = false;
        } else {
            $this->$key = null;
        }
        $this->resetPage();
    }

    public function getActiveFiltersProperty(): array
    {
        $active = [];

        if ($this->search) $active[] = ['key' => 'search', 'label' => 'Search: ' . $this->search, 'value' => null];
        
        $arrayFields = [
            'categories'      => 'Category',
            'shapes'          => 'Shape',
            'basic_colors'    => 'Color',
            'trade_colors'    => 'Trade Color',
            'origins'         => 'Origin',
            'locations'       => 'Location',
            'treatments'      => 'Treatment',
            'certificates'    => 'Certificate',
            'clarities'       => 'Clarity',
            'cut_grades'      => 'Cut Grade',
            'selection_types' => 'Selection Type',
        ];

        foreach ($arrayFields as $key => $label) {
            foreach ($this->$key as $id) {
                // Find name in lookups
                $name = $this->lookups[$key]->firstWhere('id', $id)?->name ?? $id;
                $active[] = ['key' => $key, 'label' => "{$label}: {$name}", 'value' => $id];
            }
        }

        foreach ($this->availability as $val) {
            $active[] = ['key' => 'availability', 'label' => 'Availability: ' . ucfirst($val), 'value' => $val];
        }

        if ($this->price_min) $active[] = ['key' => 'price_min', 'label' => 'Min Price: ' . $this->currency->format($this->price_min), 'value' => null];
        if ($this->price_max) $active[] = ['key' => 'price_max', 'label' => 'Max Price: ' . $this->currency->format($this->price_max), 'value' => null];
        if ($this->carat_min) $active[] = ['key' => 'carat_min', 'label' => 'Min Carat: ' . $this->carat_min . 'ct', 'value' => null];
        if ($this->carat_max) $active[] = ['key' => 'carat_max', 'label' => 'Max Carat: ' . $this->carat_max . 'ct', 'value' => null];

        if ($this->is_featured) $active[] = ['key' => 'is_featured', 'label' => 'Featured Only', 'value' => null];
        if ($this->is_new_arrival) $active[] = ['key' => 'is_new_arrival', 'label' => 'New Arrivals', 'value' => null];
        if ($this->is_investment_stone) $active[] = ['key' => 'is_investment_stone', 'label' => 'Investment Stones', 'value' => null];

        return $active;
    }

    public function render(): View
    {
        $query = Gemstone::query()
            ->with(['primaryImage', 'category', 'basicColor'])
            ->where('status', 'published'); // Only show published

        // Text Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('sku', 'like', '%' . $this->search . '%');
            });
        }

        // Multi-selects
        if (!empty($this->categories))      $query->whereIn('category_id', $this->categories);
        if (!empty($this->shapes))          $query->whereIn('shape_id', $this->shapes);
        if (!empty($this->basic_colors))    $query->whereIn('basic_color_id', $this->basic_colors);
        if (!empty($this->trade_colors))    $query->whereIn('trade_color_id', $this->trade_colors);
        if (!empty($this->origins))         $query->whereIn('origin_id', $this->origins);
        if (!empty($this->locations))       $query->whereIn('location_id', $this->locations);
        if (!empty($this->treatments))      $query->whereIn('treatment_id', $this->treatments);
        if (!empty($this->certificates))    $query->whereIn('certificate_id', $this->certificates);
        if (!empty($this->clarities))       $query->whereIn('clarity_id', $this->clarities);
        if (!empty($this->cut_grades))      $query->whereIn('cut_grade_id', $this->cut_grades);
        if (!empty($this->selection_types)) $query->whereIn('selection_type_id', $this->selection_types);
        if (!empty($this->availability))    $query->whereIn('availability', $this->availability);

        // Ranges (Convert input currency back to USD for DB query)
        $rate = $this->currency->exchange_rate;
        if ($this->price_min !== null && $this->price_min !== '') {
            $usdMin = $this->price_min / $rate;
            $query->where('price', '>=', $usdMin);
        }
        if ($this->price_max !== null && $this->price_max !== '') {
            $usdMax = $this->price_max / $rate;
            $query->where('price', '<=', $usdMax);
        }

        if ($this->carat_min !== null && $this->carat_min !== '') $query->where('carat_weight', '>=', $this->carat_min);
        if ($this->carat_max !== null && $this->carat_max !== '') $query->where('carat_weight', '<=', $this->carat_max);

        // Booleans
        if ($this->is_featured) $query->where('is_featured', true);
        if ($this->is_new_arrival) $query->where('is_new_arrival', true);
        if ($this->is_investment_stone) $query->where('is_investment_stone', true);

        // Sorting
        match ($this->sortBy) {
            'newest'         => $query->latest(),
            'oldest'         => $query->oldest(),
            'price_asc'      => $query->orderBy('price', 'asc'),
            'price_desc'     => $query->orderBy('price', 'desc'),
            'carat_asc'      => $query->orderBy('carat_weight', 'asc'),
            'carat_desc'     => $query->orderBy('carat_weight', 'desc'),
            'ppc_asc'        => $query->orderBy('price_per_carat', 'asc'),
            'ppc_desc'       => $query->orderBy('price_per_carat', 'desc'),
            default          => $query->latest(),
        };

        return view('livewire.public.catalogue.gemstone-catalogue', [
            'gemstones' => $query->paginate(24),
            'activeFilters' => $this->activeFilters,
        ]);
    }
}
