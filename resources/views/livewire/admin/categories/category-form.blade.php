<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.categories.index') }}">Categories</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $isEditing ? 'Edit Category' : 'Create Category' }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">{{ $isEditing ? 'Edit Category' : 'Add New Category' }}</flux:heading>
            <flux:subheading>Fill in the details below to {{ $isEditing ? 'update' : 'add a new' }} category.</flux:subheading>
        </div>
    </x-slot:header>

    <x-slot:actions>
        <flux:button variant="ghost" href="{{ route('admin.categories.index') }}">Cancel</flux:button>
        <flux:button variant="primary" icon="check" wire:click="save" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="save">{{ $isEditing ? 'Save Changes' : 'Create Category' }}</span>
            <span wire:loading wire:target="save">Saving...</span>
        </flux:button>
    </x-slot:actions>

    <form wire:submit="save">
        <flux:card>
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model.live.debounce.400ms="name" label="Name *" placeholder="e.g. Blue Sapphires" required />
                    
                    <div class="flex gap-2 items-end">
                        <flux:input wire:model="slug" label="Slug *" placeholder="blue-sapphires" class="font-mono flex-1" />
                        <flux:button type="button" size="sm" variant="ghost"
                            wire:click="$set('slug', '{{ \Illuminate\Support\Str::slug($name) }}')">↺</flux:button>
                    </div>
                </div>

                <flux:select wire:model="parent_id" label="Parent Category">
                    <flux:select.option value="">— No Parent (top-level) —</flux:select.option>
                    @foreach($parentOptions as $opt)
                        <flux:select.option value="{{ $opt->id }}">{{ $opt->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:textarea wire:model="description" label="Description" rows="3" placeholder="Brief description of this category..." />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model="sort_order" type="number" min="0" label="Sort Order" />
                    <div class="flex items-end pb-1">
                        <flux:checkbox wire:model="is_active" label="Active (visible on site)" />
                    </div>
                </div>

                {{-- Image Upload --}}
                <div>
                    <flux:label>Category Image</flux:label>
                    <div class="mt-2 flex items-center gap-4">
                        @if($imageFile)
                            <img src="{{ $imageFile->temporaryUrl() }}" class="w-20 h-20 rounded-lg object-cover border border-zinc-200" />
                        @elseif($isEditing && $category?->imageUrl)
                            <img src="{{ $category->imageUrl }}" class="w-20 h-20 rounded-lg object-cover border border-zinc-200" />
                        @endif
                        <input type="file" wire:model="imageFile" accept="image/*"
                            class="text-sm text-zinc-600 dark:text-zinc-400 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0
                            file:text-sm file:font-semibold file:bg-zinc-100 file:text-zinc-700 hover:file:bg-zinc-200 dark:file:bg-zinc-800 dark:file:text-zinc-300" />
                    </div>
                    @error('imageFile') <flux:error>{{ $message }}</flux:error> @enderror
                </div>

                <hr class="border-zinc-200 dark:border-zinc-800" />

                <flux:heading size="lg">SEO Information</flux:heading>
                <div class="space-y-4">
                    <flux:input wire:model="meta_title" label="Meta Title" placeholder="Max 60 characters..." />
                    <flux:textarea wire:model="meta_description" label="Meta Description" rows="2" placeholder="Max 160 characters..." />
                </div>
            </div>
        </flux:card>
    </form>
</div>
