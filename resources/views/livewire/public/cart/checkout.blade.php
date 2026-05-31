<div>
    <div class="mb-8">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('cart.index') }}">Cart</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Checkout</flux:breadcrumbs.item>
        </flux:breadcrumbs>
        <div class="mt-4">
            <flux:heading size="2xl">Secure Checkout</flux:heading>
        </div>
    </div>

    <form wire:submit="submitOrder" class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        {{-- Checkout Form --}}
        <div class="lg:col-span-2 space-y-8">
            
            <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 sm:p-8">
                <flux:heading size="lg" class="mb-6">Contact Information</flux:heading>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <flux:input wire:model="customer_name" label="Full Name" placeholder="John Doe" required />
                    <flux:input wire:model="customer_email" type="email" label="Email Address" placeholder="john@example.com" required />
                    <flux:input wire:model="customer_phone" type="tel" label="Phone Number" placeholder="+1 234 567 8900" class="sm:col-span-2" required />
                </div>
            </div>

            <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 sm:p-8">
                <flux:heading size="lg" class="mb-6">Shipping Details</flux:heading>
                <div class="space-y-6">
                    <flux:textarea wire:model="shipping_address" label="Full Shipping Address" placeholder="Street address, City, State/Province, ZIP/Postal Code, Country" rows="3" required />
                    <flux:textarea wire:model="customer_notes" label="Order Notes (Optional)" placeholder="Any special instructions or requirements?" rows="2" />
                </div>
            </div>

        </div>

        {{-- Order Summary --}}
        <div class="lg:col-span-1">
            <div class="sticky top-24 bg-zinc-50 dark:bg-zinc-900/50 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 sm:p-8">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6 max-h-[40vh] overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-zinc-200">
                    @foreach($items as $item)
                        <div class="flex gap-4">
                            <div class="w-16 h-16 shrink-0 bg-zinc-100 rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700">
                                @if($item->primaryImage)
                                    <img src="{{ asset('storage/' . $item->primaryImage->file_path) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-zinc-900 dark:text-white truncate">{{ $item->title }}</h4>
                                <p class="text-xs text-zinc-500 mt-0.5">SKU: {{ $item->sku }}</p>
                                <p class="text-sm font-mono font-bold text-zinc-900 dark:text-white mt-1">{{ $currency->format($currency->convertFromUsd($item->price)) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-zinc-200 dark:border-zinc-800 pt-6 space-y-4 mb-6">
                    <div class="flex justify-between text-sm text-zinc-600 dark:text-zinc-400">
                        <span>Subtotal</span>
                        <span class="font-mono">{{ $currency->format($currency->convertFromUsd($subtotal)) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-zinc-600 dark:text-zinc-400">
                        <span>Shipping</span>
                        <span>To be arranged</span>
                    </div>
                </div>

                <div class="border-t border-zinc-200 dark:border-zinc-800 pt-6 mb-8">
                    <div class="flex justify-between items-end">
                        <span class="font-bold text-zinc-900 dark:text-white">Estimated Total</span>
                        <span class="text-2xl font-mono font-bold text-zinc-900 dark:text-white">{{ $currency->format($currency->convertFromUsd($subtotal)) }}</span>
                    </div>
                    <p class="text-xs text-zinc-500 mt-2 text-right">No payment required today. We will contact you to arrange payment and secure shipping.</p>
                </div>

                <flux:button type="submit" variant="primary" class="w-full h-12 text-base font-medium">Submit Order Request</flux:button>
                
                <div class="mt-6 flex items-center justify-center gap-2 text-zinc-500">
                    <flux:icon.shield-check class="size-4" />
                    <span class="text-xs">Your information is secure</span>
                </div>
            </div>
        </div>

    </form>
</div>
