<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Currencies</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>
    <x-slot:header>
        <div><flux:heading size="xl">Currencies</flux:heading><flux:subheading>Manage exchange rates. USD is the base currency (rate = 1.00).</flux:subheading></div>
    </x-slot:header>
    <x-slot:actions>
        <flux:button variant="primary" icon="plus" wire:click="openCreate">Add Currency</flux:button>
    </x-slot:actions>

    <flux:card class="!p-0">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Code</flux:table.column>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Symbol</flux:table.column>
                <flux:table.column class="text-right">Rate (vs USD)</flux:table.column>
                <flux:table.column class="text-center">Default</flux:table.column>
                <flux:table.column class="text-center">Active</flux:table.column>
                <flux:table.column class="w-10"></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach($currencies as $currency)
                    <flux:table.row wire:key="{{ $currency->id }}" class="{{ $currency->is_default ? 'bg-gem-50/50 dark:bg-gem-950/20' : '' }}">
                        <flux:table.cell class="font-mono font-bold text-sm">{{ $currency->code }}</flux:table.cell>
                        <flux:table.cell class="text-sm">{{ $currency->name }}</flux:table.cell>
                        <flux:table.cell class="font-mono text-sm">{{ $currency->symbol }}</flux:table.cell>
                        <flux:table.cell class="text-right font-mono text-sm">{{ number_format($currency->exchange_rate, 6) }}</flux:table.cell>
                        <flux:table.cell class="text-center">
                            @if($currency->is_default)
                                <flux:badge size="sm" color="purple" inset="top bottom">Default</flux:badge>
                            @else
                                <flux:button size="xs" variant="ghost" wire:click="setDefault({{ $currency->id }})">Set Default</flux:button>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell class="text-center">
                            <button wire:click="toggleActive({{ $currency->id }})"
                                    class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors {{ $currency->is_active ? 'bg-gem-500' : 'bg-zinc-200 dark:bg-zinc-700' }}">
                                <span class="inline-block h-3.5 w-3.5 rounded-full bg-white shadow transform transition-transform {{ $currency->is_active ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                            </button>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:dropdown align="end">
                                <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" inset="top bottom" />
                                <flux:menu>
                                    <flux:menu.item icon="pencil" wire:click="openEdit({{ $currency->id }})">Edit</flux:menu.item>
                                    @if(! $currency->is_default)
                                        <flux:menu.separator />
                                        <flux:menu.item icon="trash" variant="danger"
                                            wire:click="deleteCurrency({{ $currency->id }})"
                                            wire:confirm="Delete {{ $currency->code }}?">Delete</flux:menu.item>
                                    @endif
                                </flux:menu>
                            </flux:dropdown>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-on:keydown.escape.window="$wire.closeModal()">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeModal"></div>
            <div class="relative z-10 bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl w-full max-w-md border border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center justify-between px-5 py-4 border-b border-zinc-200 dark:border-zinc-800">
                    <flux:heading size="lg">{{ $isEditing ? 'Edit Currency' : 'Add Currency' }}</flux:heading>
                    <flux:button variant="ghost" icon="x-mark" size="sm" wire:click="closeModal" inset="top bottom" />
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <flux:input wire:model="code" label="Code *" placeholder="USD" class="font-mono uppercase" maxlength="3"
                            :disabled="$isEditing" description="3-letter ISO code" />
                        <flux:input wire:model="symbol" label="Symbol *" placeholder="$" />
                    </div>
                    <flux:input wire:model="name" label="Name *" placeholder="US Dollar" />
                    <flux:input wire:model="exchange_rate" type="number" step="0.000001" min="0.000001" label="Exchange Rate (vs USD) *"
                        placeholder="1.000000" description="1 USD = ? of this currency. For USD: 1.00" />
                    <div class="flex gap-6">
                        <flux:checkbox wire:model="is_default" label="Set as Default" />
                        <flux:checkbox wire:model="is_active" label="Active" />
                    </div>
                    @error('code')          <flux:error>{{ $message }}</flux:error> @enderror
                    @error('exchange_rate') <flux:error>{{ $message }}</flux:error> @enderror
                </div>
                <div class="flex justify-end gap-3 px-5 py-4 border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 rounded-b-2xl">
                    <flux:button variant="ghost" wire:click="closeModal">Cancel</flux:button>
                    <flux:button variant="primary" wire:click="save" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="save">{{ $isEditing ? 'Save' : 'Add Currency' }}</span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </flux:button>
                </div>
            </div>
        </div>
    @endif
</div>
