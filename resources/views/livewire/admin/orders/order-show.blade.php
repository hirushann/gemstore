<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.orders.index') }}">Orders</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $order->order_number }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">{{ $order->order_number }}</flux:heading>
            <flux:subheading>Placed {{ $order->created_at->format('d M Y, H:i') }}</flux:subheading>
        </div>
    </x-slot:header>

    <x-slot:actions>
        <flux:button variant="ghost" icon="arrow-left" href="{{ route('admin.orders.index') }}">Back to Orders</flux:button>
        <flux:button variant="primary" wire:click="save" wire:loading.attr="disabled" icon="check">
            <span wire:loading.remove wire:target="save">Save Changes</span>
            <span wire:loading wire:target="save">Saving...</span>
        </flux:button>
    </x-slot:actions>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── LEFT COLUMN ────────────────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Order Items --}}
            <flux:card>
                <flux:heading size="sm" class="mb-4">Order Items</flux:heading>
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Gemstone</flux:table.column>
                        <flux:table.column class="text-right">Carats</flux:table.column>
                        <flux:table.column class="text-right">Price</flux:table.column>
                        <flux:table.column class="text-right">Qty</flux:table.column>
                        <flux:table.column class="text-right">Total</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @forelse($order->items as $item)
                            <flux:table.row>
                                <flux:table.cell>
                                    <div class="font-medium text-sm">{{ $item->gemstone_title }}</div>
                                    @if($item->gemstone_sku)
                                        <div class="text-xs text-zinc-500 font-mono">{{ $item->gemstone_sku }}</div>
                                    @endif
                                    @if($item->gemstone_id && $item->gemstone)
                                        <a href="{{ route('admin.gemstones.edit', $item->gemstone_id) }}"
                                           class="text-xs text-gem-600 hover:underline">View gemstone →</a>
                                    @endif
                                </flux:table.cell>
                                <flux:table.cell class="text-right font-mono text-sm">{{ $item->carat_weight }}</flux:table.cell>
                                <flux:table.cell class="text-right font-mono text-sm">${{ number_format($item->price_snapshot, 2) }}</flux:table.cell>
                                <flux:table.cell class="text-right text-sm">{{ $item->quantity }}</flux:table.cell>
                                <flux:table.cell class="text-right font-mono text-sm font-medium">${{ number_format($item->price_snapshot * $item->quantity, 2) }}</flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="5" class="text-center text-zinc-400 py-6">No items</flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>

                {{-- Totals --}}
                <div class="mt-4 border-t border-zinc-200 dark:border-zinc-700 pt-4 flex flex-col items-end gap-1 text-sm">
                    <div class="flex gap-6">
                        <span class="text-zinc-500">Subtotal</span>
                        <span class="font-mono">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex gap-6 text-red-600">
                            <span>Discount</span>
                            <span class="font-mono">−${{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex gap-6 text-base font-bold border-t border-zinc-200 dark:border-zinc-700 pt-2 mt-1">
                        <span>Total ({{ $order->currency_code }})</span>
                        <span class="font-mono">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </flux:card>

            {{-- Notes --}}
            <flux:card>
                <flux:heading size="sm" class="mb-4">Notes</flux:heading>
                <div class="space-y-4">
                    @if($order->customer_notes)
                        <div>
                            <flux:label>Customer Notes</flux:label>
                            <div class="mt-1 p-3 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $order->customer_notes }}
                            </div>
                        </div>
                    @endif
                    <flux:textarea wire:model="admin_notes" label="Admin Notes (internal)" rows="4"
                        placeholder="Internal notes about this order, visible to admins only." />
                </div>
            </flux:card>

            {{-- Activity Log --}}
            @php
                $activities = \Spatie\Activitylog\Models\Activity::where('subject_type', \App\Models\Order::class)
                    ->where('subject_id', $order->id)
                    ->latest()
                    ->take(15)
                    ->get();
            @endphp
            @if($activities->count())
                <flux:card>
                    <flux:heading size="sm" class="mb-4">Activity Timeline</flux:heading>
                    <div class="space-y-3">
                        @foreach($activities as $activity)
                            <div class="flex gap-3 text-sm">
                                <div class="w-2 h-2 rounded-full bg-gem-400 mt-1.5 shrink-0"></div>
                                <div>
                                    <div class="text-zinc-700 dark:text-zinc-300">{{ $activity->description }}</div>
                                    <div class="text-xs text-zinc-400 mt-0.5">{{ $activity->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </flux:card>
            @endif
        </div>

        {{-- ── RIGHT COLUMN ───────────────────────────────────────────────── --}}
        <div class="space-y-6">

            {{-- Order Management --}}
            <flux:card>
                <flux:heading size="sm" class="mb-4">Order Management</flux:heading>
                <div class="space-y-4">
                    <flux:select wire:model="status" label="Order Status">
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

                    <flux:select wire:model="payment_status" label="Payment Status">
                        <flux:select.option value="unpaid">Unpaid</flux:select.option>
                        <flux:select.option value="partially_paid">Partially Paid</flux:select.option>
                        <flux:select.option value="paid">Paid</flux:select.option>
                        <flux:select.option value="refunded">Refunded</flux:select.option>
                    </flux:select>

                    <flux:input wire:model="tracking_number" label="Tracking Number" placeholder="e.g. FX1234567890" />
                </div>

                @if($order->status !== 'cancelled')
                    <div class="mt-6 pt-6 border-t border-zinc-200 dark:border-zinc-700">
                        <flux:heading size="sm" class="mb-3 text-red-600 dark:text-red-400">Cancel Order</flux:heading>
                        <div class="flex flex-col gap-2">
                            <flux:button variant="danger" size="sm" class="w-full"
                                wire:click="cancelOrder(true)"
                                wire:confirm="Cancel this order AND restock gemstones?">
                                Cancel & Restock
                            </flux:button>
                            <flux:button variant="outline" size="sm" class="w-full"
                                wire:click="cancelOrder(false)"
                                wire:confirm="Cancel order but KEEP gemstones reserved?">
                                Cancel Only
                            </flux:button>
                        </div>
                    </div>
                @endif
            </flux:card>

            {{-- Customer Info --}}
            <flux:card>
                <flux:heading size="sm" class="mb-4">Customer</flux:heading>
                <div class="space-y-2 text-sm">
                    <div class="font-medium">{{ $order->customer_name }}</div>
                    <div class="text-zinc-500">{{ $order->customer_email }}</div>
                    @if($order->customer_phone)
                        <div class="text-zinc-500">{{ $order->customer_phone }}</div>
                    @endif
                    @if($order->customer)
                        <div class="pt-2">
                            <flux:button size="xs" variant="outline" href="{{ route('admin.customers.show', $order->customer) }}">
                                View Customer →
                            </flux:button>
                        </div>
                    @endif
                </div>
            </flux:card>

            {{-- Shipping Address --}}
            @if($order->shipping_address)
                <flux:card>
                    <flux:heading size="sm" class="mb-3">Shipping Address</flux:heading>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400 whitespace-pre-line">{{ $order->shipping_address }}</p>
                </flux:card>
            @endif

            {{-- Status Badges Summary --}}
            <flux:card>
                <flux:heading size="sm" class="mb-3">Current Status</flux:heading>
                <div class="flex gap-2 flex-wrap">
                    <flux:badge color="{{ $order->status_color }}">{{ $order->status_label }}</flux:badge>
                    @php $pc = match($order->payment_status) { 'paid'=>'green','partially_paid'=>'yellow','refunded'=>'purple', default=>'zinc' }; @endphp
                    <flux:badge color="{{ $pc }}">{{ ucfirst(str_replace('_',' ',$order->payment_status)) }}</flux:badge>
                </div>
            </flux:card>
        </div>
    </div>
</div>
