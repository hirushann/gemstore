<?php

namespace App\Livewire\Admin\Categories;

use App\Models\GemstoneCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class CategoryForm extends Component
{
    use WithFileUploads;

    public ?GemstoneCategory $category = null;
    public bool $isEditing = false;

    public string $name = '';
    public string $slug = '';
    public ?int $parent_id = null;
    public string $description = '';
    public int $sort_order = 0;
    public bool $is_active = true;
    public $imageFile; // for upload
    public string $meta_title = '';
    public string $meta_description = '';

    public function mount(?GemstoneCategory $category = null): void
    {
        if ($category && $category->exists) {
            $this->category = $category;
        }

        $this->isEditing = $this->category !== null && $this->category->exists;

        if ($this->isEditing) {
            $this->name = $this->category->name;
            $this->slug = $this->category->slug;
            $this->parent_id = $this->category->parent_id;
            $this->description = $this->category->description ?? '';
            $this->sort_order = $this->category->sort_order;
            $this->is_active = $this->category->is_active;
            $this->meta_title = $this->category->meta_title ?? '';
            $this->meta_description = $this->category->meta_description ?? '';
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
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:gemstone_categories,slug' . ($this->isEditing ? ',' . $this->category->id : ''),
            'parent_id'        => 'nullable|exists:gemstone_categories,id',
            'description'      => 'nullable|string',
            'sort_order'       => 'required|integer|min:0',
            'is_active'        => 'boolean',
            'imageFile'        => 'nullable|image|max:2048',
            'meta_title'       => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
        ]);

        if ($this->parent_id && $this->isEditing && $this->parent_id == $this->category->id) {
            $this->addError('parent_id', 'A category cannot be its own parent.');
            return;
        }

        $data = [
            'name'             => $this->name,
            'slug'             => $this->slug,
            'parent_id'        => $this->parent_id ?: null,
            'description'      => $this->description ?: null,
            'sort_order'       => $this->sort_order,
            'is_active'        => $this->is_active,
            'meta_title'       => $this->meta_title ?: null,
            'meta_description' => $this->meta_description ?: null,
        ];

        if ($this->imageFile) {
            $path = $this->imageFile->store('categories', 'public');
            $data['image_path'] = $path;
        }

        if ($this->isEditing) {
            $this->category->update($data);
        } else {
            $this->category = GemstoneCategory::create($data);
        }

        $this->js("Flux.toast('Category saved successfully.')");
        $this->redirectRoute('admin.categories.index', navigate: true);
    }

    public function render(): View
    {
        $parentOptions = GemstoneCategory::whereNull('parent_id');
        if ($this->isEditing) {
            $parentOptions->where('id', '!=', $this->category->id);
        }

        return view('livewire.admin.categories.category-form', [
            'parentOptions' => $parentOptions->orderBy('sort_order')->get(),
        ]);
    }
}
