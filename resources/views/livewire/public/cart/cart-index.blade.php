<div>
    <div class="mb-8">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('gemstones.index') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Shopping Cart</flux:breadcrumbs.item>
        </flux:breadcrumbs>
        <div class="mt-4">
            <flux:heading size="2xl">Your Cart</flux:heading>
        </div>
    </div>

    @if($items->isEmpty())
        <div class="text-center py-20 px-6 bg-zinc-50 dark:bg-zinc-900/50 rounded-2xl border border-zinc-200 dark:border-zinc-800">
            <flux:icon.shopping-bag class="size-16 mx-auto text-zinc-300 dark:text-zinc-700 mb-6" />
            <h3 class="text-xl font-medium text-zinc-900 dark:text-zinc-100 mb-2">Your cart is empty</h3>
            <p class="text-zinc-500 mb-8 max-w-sm mx-auto">Looks like you haven't added any gemstones to your cart yet.</p>
            <flux:button variant="primary" href="{{ route('gemstones.index') }}">Continue Shopping</flux:button>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            {{-- Cart Items --}}
            <div class="lg:col-span-2 space-y-6">
                @foreach($items as $item)
                    <div class="flex flex-col sm:flex-row gap-6 p-4 sm:p-6 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm relative group">
                        
                        {{-- Image --}}
                        <div class="w-full sm:w-32 h-32 shrink-0 bg-zinc-100 dark:bg-zinc-800 rounded-xl overflow-hidden">
                            @if($item->primaryImage)
                                <img src="{{ asset('storage/' . $item->primaryImage->file_path) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <flux:icon.photo class="size-8 text-zinc-300" />
                                </div>
                            @endif
                        </div>

                        {{-- Details --}}
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <div class="text-xs font-medium text-gem-600 dark:text-gem-400 uppercase tracking-widest mb-1">{{ $item->category->name ?? 'Uncategorized' }}</div>
                                        <a href="{{ route('gemstones.show', $item->slug) }}" class="text-lg font-bold text-zinc-900 dark:text-white hover:text-gem-600 transition-colors">
                                            {{ $item->title }}
                                        </a>
                                        <div class="text-sm font-mono text-zinc-500 mt-1">SKU: {{ $item->sku }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-lg font-mono font-bold text-zinc-900 dark:text-white">
                                            {{ $currency->format($currency->convertFromUsd($item->price)) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between mt-6">
                                <div class="text-sm text-zinc-600 dark:text-zinc-400">
                                    <span class="font-medium text-zinc-900 dark:text-zinc-200">Weight:</span> {{ $item->carat_weight }} ct
                                </div>
                                <flux:button wire:click="removeItem({{ $item->id }})" variant="ghost" size="sm" icon="trash" class="!text-red-500 hover:!bg-red-50 dark:hover:!bg-red-500/10">Remove</flux:button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Order Summary Sidebar --}}
            <div class="lg:col-span-1">
                <div class="sticky top-24 bg-zinc-50 dark:bg-zinc-900/50 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-6">Order Summary</h2>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between text-zinc-600 dark:text-zinc-400">
                            <span>Subtotal ({{ count($items) }} items)</span>
                            <span class="font-mono">{{ $currency->format($subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-zinc-600 dark:text-zinc-400">
                            <span>Shipping</span>
                            <span>Calculated at checkout</span>
                        </div>
                    </div>

                    <div class="border-t border-zinc-200 dark:border-zinc-800 pt-6 mb-8">
                        <div class="flex justify-between items-end">
                            <span class="font-bold text-zinc-900 dark:text-white">Estimated Total</span>
                            <span class="text-2xl font-mono font-bold text-zinc-900 dark:text-white">{{ $currency->format($subtotal) }}</span>
                        </div>
                        <p class="text-xs text-zinc-500 mt-2 text-right">Taxes and shipping calculated at checkout</p>
                    </div>

                    <flux:button variant="primary" class="w-full h-12 text-base font-medium" href="{{ route('checkout') }}">Proceed to Checkout</flux:button>
                    
                    <div class="mt-6 flex items-center justify-center gap-2 text-zinc-500">
                        <flux:icon.lock-closed class="size-4" />
                        <span class="text-xs">Secure Checkout Process</span>
                    </div>
                </div>
            </div>

        </div>
    @endif
</div>
