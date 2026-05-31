<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Orders</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">Orders</flux:heading>
            <flux:subheading>Manage customer orders and track fulfilment.</flux:subheading>
        </div>
    </x-slot:header>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-48">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search order #, name, email..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="status" placeholder="All Statuses" class="w-44">
            <flux:select.option value="">All Statuses</flux:select.option>
            <flux:select.option value="pending_review">Pending Review</flux:select.option>
            <flux:select.option value="confirmed">Confirmed</flux:select.option>
            <flux:select.option value="awaiting_payment">Awaiting Payment</flux:select.option>
            <flux:select.option value="paid">Paid</flux:select.option>
            <flux:select.option value="processing">Processing</flux:select.option>
            <flux:select.option value="shipped">Shipped</flux:select.option>
            <flux:select.option value="completed">Completed</flux:select.option>
            <flux:select.option value="cancelled">Cancelled</flux:select.option>
            <flux:select.option value="refunded">Refunded</flux:select.option>
        </flux:select>
        <flux:select wire:model.live="paymentStatus" placeholder="Payment Status" class="w-44">
            <flux:select.option value="">All Payments</flux:select.option>
            <flux:select.option value="unpaid">Unpaid</flux:select.option>
            <flux:select.option value="partially_paid">Partially Paid</flux:select.option>
            <flux:select.option value="paid">Paid</flux:select.option>
            <flux:select.option value="refunded">Refunded</flux:select.option>
        </flux:select>
        <flux:input wire:model.live="dateFrom" type="date" label="" class="w-40" />
        <flux:input wire:model.live="dateTo" type="date" label="" class="w-40" />
    </div>

    {{-- Table --}}
    <flux:card class="!p-0 overflow-x-auto">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Order #</flux:table.column>
                <flux:table.column>Customer</flux:table.column>
                <flux:table.column>
                    <button wire:click="sort('total')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-white">
                        Total @if($sortBy==='total') <flux:icon.chevron-up class="size-3 {{ $sortDir==='desc'?'rotate-180':'' }}" /> @endif
                    </button>
                </flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Payment</flux:table.column>
                <flux:table.column>
                    <button wire:click="sort('created_at')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-white">
                        Date @if($sortBy==='created_at') <flux:icon.chevron-up class="size-3 {{ $sortDir==='desc'?'rotate-180':'' }}" /> @endif
                    </button>
                </flux:table.column>
                <flux:table.column class="w-10"></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse($orders as $order)
                    <flux:table.row wire:key="{{ $order->id }}">
                        <flux:table.cell class="font-mono text-sm font-medium">{{ $order->order_number }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="text-sm font-medium">{{ $order->customer_name }}</div>
                            <div class="text-xs text-zinc-500">{{ $order->customer_email }}</div>
                        </flux:table.cell>
                        <flux:table.cell class="font-mono text-sm font-semibold">
                            {{ $order->currency_code }} {{ number_format($order->total, 2) }}
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" color="{{ $order->status_color }}" inset="top bottom">{{ $order->status_label }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            @php $pc = match($order->payment_status) { 'paid'=>'green','partially_paid'=>'yellow','refunded'=>'purple', default=>'zinc' }; @endphp
                            <flux:badge size="sm" color="{{ $pc }}" inset="top bottom">{{ ucfirst(str_replace('_',' ',$order->payment_status)) }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="text-sm text-zinc-500">{{ $order->created_at->format('d M Y') }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:button variant="ghost" size="sm" icon="eye" href="{{ route('admin.orders.show', $order) }}" inset="top bottom" />
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="7" class="text-center py-16">
                            <flux:icon.shopping-cart class="size-12 mx-auto text-zinc-300 mb-3" />
                            <p class="text-zinc-500 font-medium">No orders found</p>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
    <div class="mt-4">{{ $orders->links() }}</div>
</div>
