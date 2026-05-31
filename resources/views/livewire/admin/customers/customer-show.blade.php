<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.customers.index') }}">Customers</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $customer->name }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">{{ $customer->name }}</flux:heading>
            <flux:subheading>Customer since {{ $customer->created_at->format('d M Y') }}</flux:subheading>
        </div>
    </x-slot:header>

    <x-slot:actions>
        <flux:button variant="ghost" href="{{ route('admin.customers.index') }}">← Back</flux:button>
        <flux:button
            variant="{{ $customer->is_active ? 'danger' : 'primary' }}"
            wire:click="toggleActive"
            wire:confirm="{{ $customer->is_active ? 'Disable this account?' : 'Enable this account?' }}">
            {{ $customer->is_active ? 'Disable Account' : 'Enable Account' }}
        </flux:button>
    </x-slot:actions>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Profile --}}
        <div class="space-y-6">
            <flux:card>
                <flux:heading size="sm" class="mb-4">Profile</flux:heading>
                <div class="space-y-3 text-sm">
                    <div>
                        <div class="text-zinc-500 text-xs uppercase tracking-wider mb-0.5">Email</div>
                        <div>{{ $customer->email }}</div>
                    </div>
                    @if($customer->phone)
                        <div>
                            <div class="text-zinc-500 text-xs uppercase tracking-wider mb-0.5">Phone</div>
                            <div>{{ $customer->phone }}</div>
                        </div>
                    @endif
                    @if($customer->whatsapp)
                        <div>
                            <div class="text-zinc-500 text-xs uppercase tracking-wider mb-0.5">WhatsApp</div>
                            <div>{{ $customer->whatsapp }}</div>
                        </div>
                    @endif
                    @if($customer->company)
                        <div>
                            <div class="text-zinc-500 text-xs uppercase tracking-wider mb-0.5">Company</div>
                            <div>{{ $customer->company }}</div>
                        </div>
                    @endif
                    @if($customer->country)
                        <div>
                            <div class="text-zinc-500 text-xs uppercase tracking-wider mb-0.5">Country</div>
                            <div>{{ $customer->country }}</div>
                        </div>
                    @endif
                    <div class="pt-2">
                        <flux:badge color="{{ $customer->is_active ? 'green' : 'red' }}">
                            {{ $customer->is_active ? 'Active' : 'Inactive' }}
                        </flux:badge>
                    </div>
                </div>
            </flux:card>

            {{-- Stats --}}
            <flux:card>
                <flux:heading size="sm" class="mb-4">Summary</flux:heading>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Total Orders</span>
                        <span class="font-semibold">{{ $customer->orders->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Total Spent</span>
                        <span class="font-semibold font-mono">${{ number_format($customer->orders->sum('total'), 2) }}</span>
                    </div>
                    @if($customer->email_verified_at)
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Email Verified</span>
                            <flux:badge size="sm" color="green">Yes</flux:badge>
                        </div>
                    @else
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Email Verified</span>
                            <flux:badge size="sm" color="zinc">No</flux:badge>
                        </div>
                    @endif
                </div>
            </flux:card>
        </div>

        {{-- Orders --}}
        <div class="lg:col-span-2">
            <flux:card class="!p-0 overflow-hidden">
                <div class="px-4 py-3 border-b border-zinc-200 dark:border-zinc-700">
                    <flux:heading size="sm">Orders</flux:heading>
                </div>
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Order #</flux:table.column>
                        <flux:table.column>Total</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                        <flux:table.column>Date</flux:table.column>
                        <flux:table.column class="w-10"></flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @forelse($customer->orders as $order)
                            <flux:table.row>
                                <flux:table.cell class="font-mono text-sm font-medium">{{ $order->order_number }}</flux:table.cell>
                                <flux:table.cell class="font-mono text-sm">${{ number_format($order->total, 2) }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge size="sm" color="{{ $order->status_color }}" inset="top bottom">{{ $order->status_label }}</flux:badge>
                                </flux:table.cell>
                                <flux:table.cell class="text-sm text-zinc-500">{{ $order->created_at->format('d M Y') }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:button variant="ghost" size="sm" icon="eye" href="{{ route('admin.orders.show', $order) }}" inset="top bottom" />
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="5" class="text-center py-10 text-zinc-400">No orders yet.</flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </flux:card>
        </div>
    </div>
</div>
