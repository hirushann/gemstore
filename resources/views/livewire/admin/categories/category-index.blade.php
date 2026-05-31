<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Categories</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">Categories</flux:heading>
            <flux:subheading>Manage gemstone categories and sub-categories.</flux:subheading>
        </div>
    </x-slot:header>

    <x-slot:actions>
        <flux:button variant="primary" icon="plus" href="{{ route('admin.categories.create') }}">Add Category</flux:button>
    </x-slot:actions>

    {{-- Filters --}}
    <div class="flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search name or slug..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="filterActive" placeholder="All Statuses" class="w-44">
            <flux:select.option value="">All Statuses</flux:select.option>
            <flux:select.option value="1">Active</flux:select.option>
            <flux:select.option value="0">Inactive</flux:select.option>
        </flux:select>
        <flux:select wire:model.live="sortBy" class="w-44">
            <flux:select.option value="sort_order">Sort by Order</flux:select.option>
            <flux:select.option value="name">Sort by Name</flux:select.option>
            <flux:select.option value="created_at">Sort by Created</flux:select.option>
        </flux:select>
    </div>

    {{-- Table --}}
    <flux:card class="!p-0 overflow-x-auto">
        <flux:table>
            <flux:table.columns>
                <flux:table.column class="w-16">Image</flux:table.column>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Parent</flux:table.column>
                <flux:table.column class="text-center">Gemstones</flux:table.column>
                <flux:table.column class="text-center">Sub-cats</flux:table.column>
                <flux:table.column class="text-center">Order</flux:table.column>
                <flux:table.column class="text-center">Active</flux:table.column>
                <flux:table.column class="w-10"></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse($categories as $category)
                    <flux:table.row wire:key="{{ $category->id }}">
                        <flux:table.cell>
                            @if($category->imageUrl)
                                <img src="{{ $category->imageUrl }}" alt="{{ $category->name }}"
                                     class="w-10 h-10 rounded-lg object-cover border border-zinc-200 dark:border-zinc-700" />
                            @else
                                <div class="w-10 h-10 rounded-lg bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center">
                                    <flux:icon.folder class="size-4 text-zinc-400" />
                                </div>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="font-medium">{{ $category->name }}</div>
                            <div class="text-xs text-zinc-500 font-mono mt-0.5">{{ $category->slug }}</div>
                        </flux:table.cell>
                        <flux:table.cell>
                            @if($category->parent)
                                <flux:badge size="sm" color="zinc" inset="top bottom">{{ $category->parent->name }}</flux:badge>
                            @else
                                <span class="text-zinc-400 text-sm">—</span>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell class="text-center">
                            <span class="text-sm font-medium {{ $category->gemstones_count > 0 ? 'text-zinc-900 dark:text-zinc-100' : 'text-zinc-400' }}">
                                {{ $category->gemstones_count }}
                            </span>
                        </flux:table.cell>
                        <flux:table.cell class="text-center">
                            <span class="text-sm {{ $category->children_count > 0 ? 'text-gem-600 dark:text-gem-400 font-medium' : 'text-zinc-400' }}">
                                {{ $category->children_count }}
                            </span>
                        </flux:table.cell>
                        <flux:table.cell class="text-center font-mono text-sm text-zinc-500">
                            {{ $category->sort_order }}
                        </flux:table.cell>
                        <flux:table.cell class="text-center">
                            <button wire:click="toggleActive({{ $category->id }})"
                                    class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none
                                           {{ $category->is_active ? 'bg-gem-500' : 'bg-zinc-200 dark:bg-zinc-700' }}">
                                <span class="inline-block h-3.5 w-3.5 rounded-full bg-white shadow transform transition-transform
                                             {{ $category->is_active ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                            </button>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:dropdown align="end">
                                <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" inset="top bottom" />
                                <flux:menu>
                                    <flux:menu.item icon="pencil" href="{{ route('admin.categories.edit', $category) }}">Edit</flux:menu.item>
                                    <flux:menu.separator />
                                    <flux:menu.item icon="trash" variant="danger"
                                        wire:click="deleteCategory({{ $category->id }})"
                                        wire:confirm="Delete '{{ addslashes($category->name) }}'? This cannot be undone.">
                                        Delete
                                    </flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="8" class="text-center py-16">
                            <div class="flex flex-col items-center gap-3 text-zinc-500">
                                <flux:icon.folder-open class="size-12 text-zinc-300" />
                                <p class="font-medium">No categories found</p>
                                <p class="text-sm">Click "Add Category" to get started.</p>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <div class="mt-4">{{ $categories->links() }}</div>
</div>
