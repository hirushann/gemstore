<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Gemstones</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">Gemstones</flux:heading>
            <flux:subheading>Manage your gemstone catalogue.</flux:subheading>
        </div>
    </x-slot:header>

    <x-slot:actions>
        <flux:button variant="primary" icon="plus" href="{{ route('admin.gemstones.create') }}">Add Gemstone</flux:button>
    </x-slot:actions>

    {{-- Filters Bar --}}
    <div class="flex flex-col sm:flex-row gap-3 flex-wrap">
        <div class="flex-1 min-w-48">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search title or SKU..." icon="magnifying-glass" />
        </div>

        <flux:select wire:model.live="status" placeholder="All Statuses" class="w-40">
            <flux:select.option value="">All Statuses</flux:select.option>
            <flux:select.option value="published">Published</flux:select.option>
            <flux:select.option value="draft">Draft</flux:select.option>
            <flux:select.option value="archived">Archived</flux:select.option>
        </flux:select>

        <flux:select wire:model.live="availability" placeholder="All Availability" class="w-44">
            <flux:select.option value="">All Availability</flux:select.option>
            <flux:select.option value="available">Available</flux:select.option>
            <flux:select.option value="reserved">Reserved</flux:select.option>
            <flux:select.option value="sold">Sold</flux:select.option>
        </flux:select>

        <flux:select wire:model.live="category_id" placeholder="All Categories" class="w-48">
            <flux:select.option value="">All Categories</flux:select.option>
            @foreach($categories as $cat)
                <flux:select.option value="{{ $cat->id }}">{{ $cat->name }}</flux:select.option>
                @foreach($cat->children as $child)
                    <flux:select.option value="{{ $child->id }}">— {{ $child->name }}</flux:select.option>
                @endforeach
            @endforeach
        </flux:select>

        <flux:select wire:model.live="is_featured" placeholder="Featured" class="w-36">
            <flux:select.option value="">Featured: All</flux:select.option>
            <flux:select.option value="1">Featured</flux:select.option>
            <flux:select.option value="0">Not Featured</flux:select.option>
        </flux:select>

        <flux:select wire:model.live="is_investment_stone" placeholder="Investment" class="w-40">
            <flux:select.option value="">Investment: All</flux:select.option>
            <flux:select.option value="1">Investment Stone</flux:select.option>
            <flux:select.option value="0">Not Investment</flux:select.option>
        </flux:select>
    </div>

    {{-- Bulk Actions bar --}}
    @if(count($selected) > 0)
        <div class="flex items-center gap-3 p-3 bg-gem-50 dark:bg-gem-950/30 border border-gem-200 dark:border-gem-900 rounded-lg">
            <span class="text-sm font-medium text-gem-700 dark:text-gem-300">
                {{ count($selected) }} selected
            </span>
            <div class="flex items-center gap-2 flex-wrap">
                <flux:button size="sm" wire:click="bulkUpdateStatus('published')">Publish</flux:button>
                <flux:button size="sm" wire:click="bulkUpdateStatus('draft')">Set Draft</flux:button>
                <flux:button size="sm" wire:click="bulkUpdateStatus('archived')">Archive</flux:button>
                <div class="w-px h-5 bg-zinc-300 dark:bg-zinc-600 mx-1"></div>
                <flux:button size="sm" wire:click="bulkUpdateAvailability('available')">Mark Available</flux:button>
                <flux:button size="sm" wire:click="bulkUpdateAvailability('reserved')">Mark Reserved</flux:button>
                <flux:button size="sm" wire:click="bulkUpdateAvailability('sold')">Mark Sold</flux:button>
                <div class="w-px h-5 bg-zinc-300 dark:bg-zinc-600 mx-1"></div>
                <flux:button size="sm" variant="danger"
                    wire:click="deleteSelected"
                    wire:confirm="Delete {{ count($selected) }} gemstone(s)? This cannot be undone.">
                    Delete Selected
                </flux:button>
            </div>
        </div>
    @endif

    {{-- Gemstone Table --}}
    <flux:card class="!p-0 overflow-x-auto">
        <flux:table>
            <flux:table.columns>
                <flux:table.column class="w-10">
                    <flux:checkbox wire:model.live="selectAll" />
                </flux:table.column>
                <flux:table.column class="w-16">Image</flux:table.column>
                <flux:table.column>
                    <button wire:click="sortBy('title')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-white">
                        Title
                        @if($sortBy === 'title')
                            <flux:icon.chevron-up class="size-3 {{ $sortDirection === 'desc' ? 'rotate-180' : '' }}" />
                        @endif
                    </button>
                </flux:table.column>
                <flux:table.column>
                    <button wire:click="sortBy('carat_weight')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-white">
                        Carats
                        @if($sortBy === 'carat_weight')
                            <flux:icon.chevron-up class="size-3 {{ $sortDirection === 'desc' ? 'rotate-180' : '' }}" />
                        @endif
                    </button>
                </flux:table.column>
                <flux:table.column>
                    <button wire:click="sortBy('price')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-white">
                        Price
                        @if($sortBy === 'price')
                            <flux:icon.chevron-up class="size-3 {{ $sortDirection === 'desc' ? 'rotate-180' : '' }}" />
                        @endif
                    </button>
                </flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Availability</flux:table.column>
                <flux:table.column>Flags</flux:table.column>
                <flux:table.column class="w-10"></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse($gemstones as $gem)
                    <flux:table.row wire:key="{{ $gem->id }}">
                        <flux:table.cell>
                            <flux:checkbox wire:model.live="selected" value="{{ $gem->id }}" />
                        </flux:table.cell>
                        <flux:table.cell>
                            @if($gem->primaryImage)
                                <img src="{{ $gem->primaryImage->url }}" alt="{{ $gem->primaryImage->alt_text ?? $gem->title }}"
                                     class="w-12 h-12 object-cover rounded-md border border-zinc-200 dark:border-zinc-700" />
                            @else
                                <div class="w-12 h-12 rounded-md bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center border border-zinc-200 dark:border-zinc-700">
                                    <flux:icon.photo class="size-5 text-zinc-400" />
                                </div>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <a href="{{ route('admin.gemstones.edit', $gem) }}" class="font-medium hover:underline line-clamp-1">{{ $gem->title }}</a>
                            <div class="text-xs text-zinc-500 mt-0.5">{{ $gem->sku }} · {{ $gem->category?->name }}</div>
                        </flux:table.cell>
                        <flux:table.cell class="font-mono text-sm">{{ $gem->carat_weight }}</flux:table.cell>
                        <flux:table.cell class="font-mono text-sm">
                            @if($gem->price)
                                ${{ number_format($gem->price, 0) }}
                            @else
                                <span class="text-zinc-400">—</span>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            @if($gem->status === 'published')
                                <flux:badge size="sm" color="green" inset="top bottom">Published</flux:badge>
                            @elseif($gem->status === 'draft')
                                <flux:badge size="sm" color="zinc" inset="top bottom">Draft</flux:badge>
                            @else
                                <flux:badge size="sm" color="orange" inset="top bottom">Archived</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            @if($gem->availability === 'available')
                                <flux:badge size="sm" color="green" inset="top bottom">Available</flux:badge>
                            @elseif($gem->availability === 'reserved')
                                <flux:badge size="sm" color="yellow" inset="top bottom">Reserved</flux:badge>
                            @else
                                <flux:badge size="sm" color="red" inset="top bottom">Sold</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex gap-1 flex-wrap">
                                @if($gem->is_featured) <flux:badge size="sm" color="purple" inset="top bottom">Featured</flux:badge> @endif
                                @if($gem->is_new_arrival) <flux:badge size="sm" color="blue" inset="top bottom">New</flux:badge> @endif
                                @if($gem->is_investment_stone) <flux:badge size="sm" color="gold" inset="top bottom">Investment</flux:badge> @endif
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:dropdown align="end">
                                <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" inset="top bottom" />
                                <flux:menu>
                                    <flux:menu.item icon="pencil" href="{{ route('admin.gemstones.edit', $gem) }}">Edit</flux:menu.item>
                                    <flux:menu.separator />
                                    <flux:menu.item icon="trash" variant="danger"
                                        wire:click="deleteGemstone({{ $gem->id }})"
                                        wire:confirm="Delete '{{ addslashes($gem->title) }}'? This cannot be undone.">
                                        Delete
                                    </flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="9" class="text-center py-16">
                            <div class="flex flex-col items-center gap-3 text-zinc-500">
                                <flux:icon.sparkles class="size-10 text-zinc-300" />
                                <p class="font-medium">No gemstones found</p>
                                <p class="text-sm">Try adjusting your search or filters.</p>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <div class="mt-4">
        {{ $gemstones->links() }}
    </div>
</div>
