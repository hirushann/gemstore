<?php

namespace App\Livewire\Admin\Attributes;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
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

#[Layout('components.layouts.admin')]
class AttributeForm extends Component
{
    public string $group;
    public ?int $editingId = null;
    public bool $isEditing = false;
    public $modelInstance = null;

    // Form Fields
    public string $name = '';
    public string $slug = '';
    public int $sort_order = 0;
    public bool $is_active = true;
    
    // Group-specific fields
    public string $hex_code = '';
    public ?int $basic_color_id = null;
    public string $country_code = '';
    public string $short_code = '';
    public string $description = '';
    public string $full_name = '';
    public string $website_url = '';

    public array $groups = [
        'shapes'           => ['label' => 'Shapes', 'model' => Shape::class, 'addLabel' => 'Add Shape'],
        'basic_colors'     => ['label' => 'Basic Colors', 'model' => BasicColor::class, 'addLabel' => 'Add Color'],
        'trade_colors'     => ['label' => 'Trade Colors', 'model' => TradeColor::class, 'addLabel' => 'Add Color'],
        'origins'          => ['label' => 'Origins', 'model' => Origin::class, 'addLabel' => 'Add Origin'],
        'locations'        => ['label' => 'Locations', 'model' => Location::class, 'addLabel' => 'Add Location'],
        'treatments'       => ['label' => 'Treatments', 'model' => Treatment::class, 'addLabel' => 'Add Treatment'],
        'certificates'     => ['label' => 'Certificates', 'model' => Certificate::class, 'addLabel' => 'Add Certificate'],
        'clarities'        => ['label' => 'Clarities', 'model' => Clarity::class, 'addLabel' => 'Add Clarity'],
        'cut_grades'       => ['label' => 'Cut Grades', 'model' => CutGrade::class, 'addLabel' => 'Add Cut Grade'],
        'selection_types'  => ['label' => 'Selection Types', 'model' => SelectionType::class, 'addLabel' => 'Add Type'],
    ];

    public function mount(string $group, ?int $id = null): void
    {
        if (!array_key_exists($group, $this->groups)) {
            abort(404);
        }

        $this->group = $group;

        if ($id) {
            $modelClass = $this->groups[$group]['model'];
            $this->modelInstance = $modelClass::findOrFail($id);
            $this->editingId = $this->modelInstance->id;
            $this->isEditing = true;

            $this->name = $this->modelInstance->name ?? '';
            $this->slug = $this->modelInstance->slug ?? '';
            $this->sort_order = $this->modelInstance->sort_order ?? 0;
            $this->is_active = $this->modelInstance->is_active ?? true;

            $this->hex_code = $this->modelInstance->hex_code ?? '';
            $this->basic_color_id = $this->modelInstance->basic_color_id ?? null;
            $this->country_code = $this->modelInstance->country_code ?? '';
            $this->short_code = $this->modelInstance->short_code ?? '';
            $this->description = $this->modelInstance->description ?? '';
            $this->full_name = $this->modelInstance->full_name ?? '';
            $this->website_url = $this->modelInstance->website_url ?? '';
        }
    }

    public function updatedName($value): void
    {
        if (! $this->isEditing && empty($this->slug)) {
            $this->slug = Str::slug($value);
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug ?: Str::slug($this->name),
            'sort_order' => $this->sort_order ?: 0,
            'is_active' => $this->is_active,
        ];

        if ($this->group === 'basic_colors') {
            $data['hex_code'] = $this->hex_code;
        } elseif ($this->group === 'trade_colors') {
            $data['basic_color_id'] = $this->basic_color_id;
        } elseif ($this->group === 'origins') {
            $data['country_code'] = $this->country_code;
        } elseif ($this->group === 'treatments') {
            $data['short_code'] = $this->short_code;
            $data['description'] = $this->description;
        } elseif ($this->group === 'certificates') {
            $data['full_name'] = $this->full_name;
            $data['website_url'] = $this->website_url;
        } elseif ($this->group === 'clarities') {
            $data['short_code'] = $this->short_code;
        }

        $modelClass = $this->groups[$this->group]['model'];

        if ($this->isEditing) {
            $this->modelInstance->update($data);
        } else {
            $this->modelInstance = $modelClass::create($data);
        }

        $this->js("Flux.toast('Attribute saved successfully.')");
        $this->redirectRoute('admin.attributes.index', navigate: true);
    }

    public function render(): View
    {
        $basicColors = ($this->group === 'trade_colors') ? BasicColor::orderBy('sort_order')->get() : [];

        return view('livewire.admin.attributes.attribute-form', [
            'config' => $this->groups[$this->group],
            'basicColors' => $basicColors,
        ]);
    }
}
