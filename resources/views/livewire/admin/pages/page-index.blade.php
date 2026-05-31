<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>CMS Pages</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>
    <x-slot:header>
        <div><flux:heading size="xl">CMS Pages</flux:heading><flux:subheading>Manage static content pages.</flux:subheading></div>
    </x-slot:header>
    <x-slot:actions>
        <flux:button variant="primary" icon="plus" wire:click="openCreate">New Page</flux:button>
    </x-slot:actions>

    <div class="flex gap-3 flex-wrap">
        <div class="flex-1 min-w-48">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search title or slug..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="filterStatus" placeholder="All Statuses" class="w-40">
            <flux:select.option value="">All Statuses</flux:select.option>
            <flux:select.option value="published">Published</flux:select.option>
            <flux:select.option value="draft">Draft</flux:select.option>
        </flux:select>
    </div>

    <flux:card class="!p-0">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Title</flux:table.column>
                <flux:table.column>Slug</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column class="text-center">Order</flux:table.column>
                <flux:table.column>Updated</flux:table.column>
                <flux:table.column class="w-10"></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse($pages as $page)
                    <flux:table.row wire:key="{{ $page->id }}">
                        <flux:table.cell class="font-medium text-sm">{{ $page->title }}</flux:table.cell>
                        <flux:table.cell class="font-mono text-xs text-zinc-500">{{ $page->slug }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" color="{{ $page->status === 'published' ? 'green' : 'zinc' }}" inset="top bottom">
                                {{ ucfirst($page->status) }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="text-center font-mono text-sm text-zinc-500">{{ $page->sort_order }}</flux:table.cell>
                        <flux:table.cell class="text-sm text-zinc-500">{{ $page->updated_at->format('d M Y') }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:dropdown align="end">
                                <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" inset="top bottom" />
                                <flux:menu>
                                    <flux:menu.item icon="pencil" wire:click="openEdit({{ $page->id }})">Edit</flux:menu.item>
                                    <flux:menu.separator />
                                    <flux:menu.item icon="trash" variant="danger"
                                        wire:click="deletePage({{ $page->id }})"
                                        wire:confirm="Delete '{{ addslashes($page->title) }}'?">Delete</flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="text-center py-14">
                            <flux:icon.document-text class="size-10 mx-auto text-zinc-300 mb-2" />
                            <p class="text-zinc-500">No pages yet. Create your first page.</p>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
    <div class="mt-4">{{ $pages->links() }}</div>

    {{-- Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-on:keydown.escape.window="$wire.closeModal()">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeModal"></div>
            <div class="relative z-10 bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto border border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center justify-between px-6 py-4 border-b border-zinc-200 dark:border-zinc-800">
                    <flux:heading size="lg">{{ $isEditing ? 'Edit Page' : 'New Page' }}</flux:heading>
                    <flux:button variant="ghost" icon="x-mark" size="sm" wire:click="closeModal" inset="top bottom" />
                </div>
                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <flux:input wire:model.live.debounce.400ms="title" label="Title *" placeholder="Page title" required />
                        <div class="flex gap-2 items-end">
                            <flux:input wire:model="slug" label="Slug *" class="font-mono flex-1 text-sm" required />
                            <flux:button type="button" size="sm" variant="ghost"
                                wire:click="$set('slug', '{{ \Illuminate\Support\Str::slug($title) }}')">↺</flux:button>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <flux:select wire:model="status" label="Status">
                            <flux:select.option value="draft">Draft</flux:select.option>
                            <flux:select.option value="published">Published</flux:select.option>
                        </flux:select>
                        <flux:input wire:model="sort_order" type="number" min="0" label="Sort Order" />
                    </div>
                    <div>
                        <flux:label>Content</flux:label>
                        <flux:textarea wire:model="content" rows="12" class="font-mono text-sm mt-2"
                            placeholder="Page content — supports basic HTML..." />
                    </div>
                    <flux:separator />
                    <flux:heading size="sm" class="text-zinc-500">SEO</flux:heading>
                    <flux:input wire:model="meta_title" label="Meta Title" placeholder="Max 60 chars" description="{{ strlen($meta_title) }}/60" />
                    <flux:textarea wire:model="meta_description" label="Meta Description" rows="3" placeholder="Max 160 chars" description="{{ strlen($meta_description) }}/160" />
                    @error('title') <flux:error>{{ $message }}</flux:error> @enderror
                    @error('slug')  <flux:error>{{ $message }}</flux:error> @enderror
                </div>
                <div class="flex justify-end gap-3 px-6 py-4 border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 rounded-b-2xl">
                    <flux:button variant="ghost" wire:click="closeModal">Cancel</flux:button>
                    <flux:button variant="primary" wire:click="save" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="save">{{ $isEditing ? 'Save Changes' : 'Create Page' }}</span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </flux:button>
                </div>
            </div>
        </div>
    @endif
</div>
