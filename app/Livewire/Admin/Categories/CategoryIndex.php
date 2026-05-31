<?php

namespace App\Livewire\Admin\Categories;

use App\Models\GemstoneCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class CategoryIndex extends Component
{
    use WithPagination, WithFileUploads;

    // ── Filters ───────────────────────────────────────────────────────────────
    #[Url] public string $search       = '';
    #[Url] public string $filterActive = '';
    #[Url] public string $sortBy       = 'sort_order';
    #[Url] public string $sortDir      = 'asc';

    // ── Filter Reactivity ─────────────────────────────────────────────────────

    public function updatedSearch():       void { $this->resetPage(); }
    public function updatedFilterActive(): void { $this->resetPage(); }

    // ── Sort ──────────────────────────────────────────────────────────────────

    public function sort(string $field): void
    {
        if ($this->sortBy === $field) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDir = 'asc';
        }
    }

    // ── Toggle Active ─────────────────────────────────────────────────────────

    public function toggleActive(int $id): void
    {
        $cat = GemstoneCategory::findOrFail($id);
        $cat->update(['is_active' => ! $cat->is_active]);
        $status = $cat->fresh()->is_active ? 'activated' : 'deactivated';
        $this->js("Flux.toast('Category {$status}.')");
    }

    // ── Delete ────────────────────────────────────────────────────────────────

    public function deleteCategory(int $id): void
    {
        $cat = GemstoneCategory::withCount(['gemstones', 'children'])->findOrFail($id);

        if ($cat->gemstones_count > 0) {
            $this->js("Flux.toast('Cannot delete: {$cat->gemstones_count} gemstone(s) are assigned to this category.', {variant: 'danger'})");
            return;
        }

        if ($cat->children_count > 0) {
            $this->js("Flux.toast('Cannot delete: this category has {$cat->children_count} sub-categor" . "y/ies.', {variant: 'danger'})");
            return;
        }

        if ($cat->image) {
            Storage::disk('public')->delete($cat->image);
        }

        $cat->delete();
        $this->js("Flux.toast('Category deleted.')");
    }

    // ── Render ────────────────────────────────────────────────────────────────

    public function render(): View
    {
        $query = GemstoneCategory::query()
            ->withCount(['gemstones', 'children'])
            ->with('parent')
            ->when($this->search, fn ($q) =>
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('slug', 'like', '%' . $this->search . '%')
            )
            ->when($this->filterActive !== '', fn ($q) =>
                $q->where('is_active', $this->filterActive === '1')
            )
            ->orderBy($this->sortBy, $this->sortDir);

        return view('livewire.admin.categories.category-index', [
            'categories' => $query->paginate(15),
        ]);
    }
}
