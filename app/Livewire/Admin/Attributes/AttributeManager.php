<?php

namespace App\Livewire\Admin\Attributes;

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
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class AttributeManager extends Component
{
    use WithPagination;

    // ── Active Group ──────────────────────────────────────────────────────────
    #[Url] public string $group  = 'shapes';
    public string $search = '';

    // ── Groups Configuration ──────────────────────────────────────────────────

    public function getGroups(): array
    {
        return [
            'shapes'          => ['label' => 'Shapes',          'model' => Shape::class,         'addLabel' => 'Add Shape'],
            'basic_colors'    => ['label' => 'Basic Colors',     'model' => BasicColor::class,    'addLabel' => 'Add Basic Color'],
            'trade_colors'    => ['label' => 'Trade Colors',     'model' => TradeColor::class,    'addLabel' => 'Add Trade Color'],
            'origins'         => ['label' => 'Origins',          'model' => Origin::class,        'addLabel' => 'Add Origin'],
            'locations'       => ['label' => 'Locations',        'model' => Location::class,      'addLabel' => 'Add Location'],
            'treatments'      => ['label' => 'Treatments',       'model' => Treatment::class,     'addLabel' => 'Add Treatment'],
            'certificates'    => ['label' => 'Certificates',     'model' => Certificate::class,   'addLabel' => 'Add Certificate'],
            'clarities'       => ['label' => 'Clarities',        'model' => Clarity::class,       'addLabel' => 'Add Clarity'],
            'cut_grades'      => ['label' => 'Cut Grades',       'model' => CutGrade::class,      'addLabel' => 'Add Cut Grade'],
            'selection_types' => ['label' => 'Selection Types',  'model' => SelectionType::class, 'addLabel' => 'Add Selection Type'],
        ];
    }

    public function currentConfig(): array
    {
        return $this->getGroups()[$this->group] ?? $this->getGroups()['shapes'];
    }

    public function currentModel(): string
    {
        return $this->currentConfig()['model'];
    }

    // ── Group Switch ──────────────────────────────────────────────────────────

    public function setGroup(string $group): void
    {
        $this->group = $group;
        $this->search = '';
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // ── Toggle Active ─────────────────────────────────────────────────────────

    public function toggleActive(int $id): void
    {
        $model = $this->currentModel();
        $item  = $model::findOrFail($id);
        $item->update(['is_active' => ! $item->is_active]);
        $state = $item->fresh()->is_active ? 'activated' : 'deactivated';
        $this->js("Flux.toast('" . addslashes($item->name) . " {$state}.')");
    }

    // ── Delete ────────────────────────────────────────────────────────────────

    public function deleteItem(int $id): void
    {
        $model = $this->currentModel();
        $item  = $model::find($id);

        if (! $item) return;

        // For Trade Colors, warn if in use
        if ($this->group === 'trade_colors') {
            $count = \App\Models\Gemstone::where('trade_color_id', $id)->count();
            if ($count > 0) {
                $this->js("Flux.toast('Cannot delete: {$count} gemstone(s) use this trade color.', {variant: 'danger'})");
                return;
            }
        }

        // For Basic Colors, prevent if trade colors exist under it
        if ($this->group === 'basic_colors') {
            $count = TradeColor::where('basic_color_id', $id)->count();
            if ($count > 0) {
                $this->js("Flux.toast('Cannot delete: {$count} trade color(s) belong to this basic color.', {variant: 'danger'})");
                return;
            }
        }

        $item->delete();
        $this->js("Flux.toast('Deleted successfully.')");
    }

    // ── Render ────────────────────────────────────────────────────────────────

    public function render(): View
    {
        $model = $this->currentModel();

        $items = $model::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', '%' . $this->search . '%'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(25);

        return view('livewire.admin.attributes.attribute-manager', [
            'groups'      => $this->getGroups(),
            'config'      => $this->currentConfig(),
            'items'       => $items,
            'basicColors' => BasicColor::active()->ordered()->get(),
        ]);
    }
}
