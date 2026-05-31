<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Customers</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">Customers</flux:heading>
            <flux:subheading>Browse and manage registered customers.</flux:subheading>
        </div>
    </x-slot:header>

    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-48">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search name, email, phone..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="filterActive" placeholder="All Statuses" class="w-40">
            <flux:select.option value="">All Statuses</flux:select.option>
            <flux:select.option value="1">Active</flux:select.option>
            <flux:select.option value="0">Inactive</flux:select.option>
        </flux:select>
    </div>

    <flux:card class="!p-0 overflow-x-auto">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Customer</flux:table.column>
                <flux:table.column>Phone</flux:table.column>
                <flux:table.column>Country</flux:table.column>
                <flux:table.column class="text-right">Orders</flux:table.column>
                <flux:table.column class="text-right">Total Spent</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Registered</flux:table.column>
                <flux:table.column class="w-10"></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse($customers as $customer)
                    <flux:table.row wire:key="{{ $customer->id }}">
                        <flux:table.cell>
                            <div class="font-medium text-sm">{{ $customer->name }}</div>
                            <div class="text-xs text-zinc-500">{{ $customer->email }}</div>
                        </flux:table.cell>
                        <flux:table.cell class="text-sm text-zinc-600 dark:text-zinc-400">{{ $customer->phone ?? '—' }}</flux:table.cell>
                        <flux:table.cell class="text-sm text-zinc-600 dark:text-zinc-400">{{ $customer->country ?? '—' }}</flux:table.cell>
                        <flux:table.cell class="text-right font-mono text-sm">{{ $customer->orders_count }}</flux:table.cell>
                        <flux:table.cell class="text-right font-mono text-sm">
                            @if($customer->orders_sum_total)
                                ${{ number_format($customer->orders_sum_total, 2) }}
                            @else
                                <span class="text-zinc-400">$0.00</span>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" color="{{ $customer->is_active ? 'green' : 'zinc' }}" inset="top bottom">
                                {{ $customer->is_active ? 'Active' : 'Inactive' }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="text-sm text-zinc-500">{{ $customer->created_at->format('d M Y') }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:button variant="ghost" size="sm" icon="eye" href="{{ route('admin.customers.show', $customer) }}" inset="top bottom" />
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="8" class="text-center py-16">
                            <flux:icon.users class="size-12 mx-auto text-zinc-300 mb-3" />
                            <p class="text-zinc-500 font-medium">No customers found</p>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
    <div class="mt-4">{{ $customers->links() }}</div>
</div>
