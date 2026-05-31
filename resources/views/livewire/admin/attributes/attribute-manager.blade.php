<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Attributes</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $config['label'] }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">Attributes</flux:heading>
            <flux:subheading>Manage all gemstone attribute lookups in one place.</flux:subheading>
        </div>
    </x-slot:header>

    <x-slot:actions>
        <flux:button variant="primary" icon="plus" href="{{ route('admin.attributes.create', $group) }}">Add {{ $config['label'] }}</flux:button>
    </x-slot:actions>

    <div class="flex flex-col lg:flex-row gap-6">

        {{-- ── Sidebar Pills ──────────────────────────────────────────────────── --}}
        <aside class="lg:w-52 shrink-0">
            <flux:card class="!p-2">
                <nav class="flex flex-col gap-0.5">
                    @foreach($groups as $key => $groupConfig)
                        <button
                            wire:click="setGroup('{{ $key }}')"
                            class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium transition-colors
                                   {{ $group === $key
                                      ? 'bg-gem-100 text-gem-700 dark:bg-gem-950/50 dark:text-gem-300'
                                      : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' }}">
                            {{ $groupConfig['label'] }}
                        </button>
                    @endforeach
                </nav>
            </flux:card>
        </aside>

        {{-- ── Main Content ───────────────────────────────────────────────────── --}}
        <div class="flex-1 min-w-0 space-y-4">

            {{-- Search bar --}}
            <div class="flex items-center gap-3">
                <div class="flex-1">
                    <flux:input wire:model.live.debounce.300ms="search"
                        placeholder="Search {{ strtolower($config['label']) }}..."
                        icon="magnifying-glass" />
                </div>
            </div>

            {{-- Table --}}
            <flux:card class="!p-0 overflow-x-auto">
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Name</flux:table.column>
                        <flux:table.column>Slug</flux:table.column>

                        {{-- Group-specific columns --}}
                        @if($group === 'basic_colors')
                            <flux:table.column>Hex</flux:table.column>
                        @elseif($group === 'trade_colors')
                            <flux:table.column>Basic Color</flux:table.column>
                        @elseif($group === 'origins')
                            <flux:table.column>Country Code</flux:table.column>
                        @elseif($group === 'treatments' || $group === 'clarities')
                            <flux:table.column>Short Code</flux:table.column>
                        @elseif($group === 'certificates')
                            <flux:table.column>Full Name</flux:table.column>
                        @endif

                        <flux:table.column class="text-center w-20">Order</flux:table.column>
                        <flux:table.column class="text-center w-20">Active</flux:table.column>
                        <flux:table.column class="w-10"></flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @forelse($items as $item)
                            <flux:table.row wire:key="{{ $group }}-{{ $item->id }}">
                                <flux:table.cell>
                                    <div class="flex items-center gap-2">
                                        {{-- Color swatch for basic_colors --}}
                                        @if($group === 'basic_colors' && $item->hex_code)
                                            <div class="w-4 h-4 rounded-full border border-zinc-200 dark:border-zinc-700 shrink-0"
                                                 style="background-color: {{ $item->hex_code }}"></div>
                                        @endif
                                        <span class="font-medium text-sm">{{ $item->name }}</span>
                                    </div>
                                </flux:table.cell>
                                <flux:table.cell class="font-mono text-xs text-zinc-500">
                                    {{ $item->slug ?? '—' }}
                                </flux:table.cell>

                                {{-- Group-specific cells --}}
                                @if($group === 'basic_colors')
                                    <flux:table.cell class="font-mono text-xs">{{ $item->hex_code ?? '—' }}</flux:table.cell>
                                @elseif($group === 'trade_colors')
                                    <flux:table.cell>
                                        @if($item->basicColor)
                                            <flux:badge size="sm" color="zinc" inset="top bottom">{{ $item->basicColor->name }}</flux:badge>
                                        @else
                                            <span class="text-zinc-400">—</span>
                                        @endif
                                    </flux:table.cell>
                                @elseif($group === 'origins')
                                    <flux:table.cell class="font-mono text-xs text-zinc-500">{{ $item->country_code ?? '—' }}</flux:table.cell>
                                @elseif($group === 'treatments' || $group === 'clarities')
                                    <flux:table.cell class="font-mono text-xs font-medium">{{ $item->short_code ?? '—' }}</flux:table.cell>
                                @elseif($group === 'certificates')
                                    <flux:table.cell class="text-sm text-zinc-600 dark:text-zinc-400">{{ $item->full_name ?? '—' }}</flux:table.cell>
                                @endif

                                <flux:table.cell class="text-center font-mono text-sm text-zinc-500">{{ $item->sort_order }}</flux:table.cell>
                                <flux:table.cell class="text-center">
                                    <button wire:click="toggleActive({{ $item->id }})"
                                            class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none
                                                   {{ $item->is_active ? 'bg-gem-500' : 'bg-zinc-200 dark:bg-zinc-700' }}">
                                        <span class="inline-block h-3.5 w-3.5 rounded-full bg-white shadow transform transition-transform
                                                     {{ $item->is_active ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                                    </button>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <flux:dropdown align="end">
                                        <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" inset="top bottom" />
                                        <flux:menu>
                                            <flux:menu.item icon="pencil" href="{{ route('admin.attributes.edit', [$group, $item->id]) }}">Edit</flux:menu.item>
                                            <flux:menu.separator />
                                            <flux:menu.item icon="trash" variant="danger"
                                                wire:click="deleteItem({{ $item->id }})"
                                                wire:confirm="Delete '{{ addslashes($item->name) }}'?">
                                                Delete
                                            </flux:menu.item>
                                        </flux:menu>
                                    </flux:dropdown>
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="7" class="text-center py-14">
                                    <div class="flex flex-col items-center gap-3 text-zinc-500">
                                        <flux:icon.tag class="size-10 text-zinc-300" />
                                        <p class="font-medium">No {{ strtolower($config['label']) }} found</p>
                                        <p class="text-sm">Click "{{ $config['addLabel'] }}" to add one.</p>
                                    </div>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </flux:card>

            <div>{{ $items->links() }}</div>
        </div>
</div>
