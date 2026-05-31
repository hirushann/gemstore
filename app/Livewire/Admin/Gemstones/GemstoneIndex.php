<?php

namespace App\Livewire\Admin\Gemstones;

use App\Models\Gemstone;
use App\Models\GemstoneCategory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class GemstoneIndex extends Component
{
    use WithPagination;

    // Search & Filters
    #[Url] public string $search = '';
    #[Url] public string $status = '';
    #[Url] public string $availability = '';
    #[Url] public string $category_id = '';
    #[Url] public string $is_featured = '';
    #[Url] public string $is_new_arrival = '';
    #[Url] public string $is_investment_stone = '';

    // Sorting
    #[Url] public string $sortBy = 'created_at';
    #[Url] public string $sortDirection = 'desc';

    // Bulk Actions
    public array $selected = [];
    public bool $selectAll = false;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selected = $this->getGemstonesQuery()->pluck('id')->map(fn($id) => (string) $id)->toArray();
        } else {
            $this->selected = [];
        }
    }

    public function sortBy(string $field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
            $this->sortBy = $field;
        }
    }

    // ── Bulk Actions ──────────────────────────────────────────────────────────

    public function bulkUpdateStatus(string $status)
    {
        Gemstone::whereIn('id', $this->selected)->update(['status' => $status]);
        $this->resetSelection();
        $this->dispatch('toast', message: "Selected gemstones marked as $status.", type: 'success');
    }

    public function bulkUpdateAvailability(string $availability)
    {
        Gemstone::whereIn('id', $this->selected)->update(['availability' => $availability]);
        $this->resetSelection();
        $this->dispatch('toast', message: "Selected gemstones marked as $availability.", type: 'success');
    }

    public function deleteSelected()
    {
        Gemstone::whereIn('id', $this->selected)->delete();
        $this->resetSelection();
        $this->dispatch('toast', message: 'Selected gemstones deleted.', type: 'success');
    }

    public function deleteGemstone(int $id)
    {
        Gemstone::find($id)?->delete();
        $this->dispatch('toast', message: 'Gemstone deleted.', type: 'success');
    }

    private function resetSelection()
    {
        $this->selected = [];
        $this->selectAll = false;
    }

    // ── Query ─────────────────────────────────────────────────────────────────

    private function getGemstonesQuery()
    {
        return Gemstone::query()
            ->with(['category', 'primaryImage'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->availability, fn ($q) => $q->where('availability', $this->availability))
            ->when($this->category_id, fn ($q) => $q->where('category_id', $this->category_id))
            ->when($this->is_featured !== '', fn ($q) => $q->where('is_featured', $this->is_featured === '1'))
            ->when($this->is_new_arrival !== '', fn ($q) => $q->where('is_new_arrival', $this->is_new_arrival === '1'))
            ->when($this->is_investment_stone !== '', fn ($q) => $q->where('is_investment_stone', $this->is_investment_stone === '1'))
            ->orderBy($this->sortBy, $this->sortDirection);
    }

    public function render(): View
    {
        return view('livewire.admin.gemstones.gemstone-index', [
            'gemstones' => $this->getGemstonesQuery()->paginate(20),
            'categories' => GemstoneCategory::whereNull('parent_id')->with('children')->orderBy('sort_order')->get(),
        ]);
    }
}
