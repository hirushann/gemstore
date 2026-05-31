<?php

namespace App\Livewire\Admin\Pages;

use App\Models\CmsPage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class PageIndex extends Component
{
    use WithPagination;

    #[Url] public string $search       = '';
    #[Url] public string $filterStatus = '';

    // Modal
    public bool  $showModal  = false;
    public bool  $isEditing  = false;
    public ?int  $editingId  = null;

    // Form
    public string $title            = '';
    public string $slug             = '';
    public string $content          = '';
    public string $meta_title       = '';
    public string $meta_description = '';
    public string $status           = 'draft';
    public int    $sort_order       = 0;

    public function updatedSearch(): void { $this->resetPage(); }

    public function updatedTitle(string $value): void
    {
        if (! $this->isEditing) {
            $this->slug = Str::slug($value);
        }
    }

    public function openCreate(): void { $this->resetForm(); $this->showModal = true; }

    public function openEdit(int $id): void
    {
        $page = CmsPage::findOrFail($id);
        $this->editingId        = $id;
        $this->isEditing        = true;
        $this->title            = $page->title;
        $this->slug             = $page->slug;
        $this->content          = $page->content ?? '';
        $this->meta_title       = $page->meta_title ?? '';
        $this->meta_description = $page->meta_description ?? '';
        $this->status           = $page->status;
        $this->sort_order       = $page->sort_order ?? 0;
        $this->showModal        = true;
    }

    public function closeModal(): void { $this->showModal = false; $this->resetForm(); }

    public function save(): void
    {
        $slugRule = 'required|string|max:255|unique:cms_pages,slug' . ($this->editingId ? ',' . $this->editingId : '');
        $this->validate([
            'title'            => 'required|string|max:255',
            'slug'             => $slugRule,
            'status'           => 'required|in:draft,published,archived',
            'meta_title'       => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'sort_order'       => 'nullable|integer|min:0',
        ]);

        $data = [
            'title'            => $this->title,
            'slug'             => $this->slug ?: Str::slug($this->title),
            'content'          => $this->content ?: null,
            'meta_title'       => $this->meta_title ?: null,
            'meta_description' => $this->meta_description ?: null,
            'status'           => $this->status,
            'sort_order'       => $this->sort_order ?? 0,
        ];

        if ($this->isEditing) {
            CmsPage::find($this->editingId)->update($data);
            $msg = 'Page updated.';
        } else {
            CmsPage::create($data);
            $msg = 'Page created.';
        }

        $this->closeModal();
        $this->js("Flux.toast('" . addslashes($msg) . "')");
    }

    public function deletePage(int $id): void
    {
        CmsPage::find($id)?->delete();
        $this->js("Flux.toast('Page deleted.')");
    }

    private function resetForm(): void
    {
        $this->editingId = null; $this->isEditing = false;
        $this->title = ''; $this->slug = ''; $this->content = '';
        $this->meta_title = ''; $this->meta_description = '';
        $this->status = 'draft'; $this->sort_order = 0;
        $this->resetValidation();
    }

    public function render(): View
    {
        $pages = CmsPage::query()
            ->when($this->search, fn ($q) =>
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('slug', 'like', '%' . $this->search . '%')
            )
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(20);

        return view('livewire.admin.pages.page-index', compact('pages'));
    }
}
