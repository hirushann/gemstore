<div>
    <div class="max-w-3xl mx-auto mt-12 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 dark:bg-green-900/30 rounded-full mb-8">
            <flux:icon.check class="size-10 text-green-600 dark:text-green-500" />
        </div>
        
        <flux:heading size="2xl" class="mb-4">Order Request Received</flux:heading>
        <p class="text-zinc-500 dark:text-zinc-400 text-lg mb-8">
            Thank you, {{ explode(' ', $order->customer_name)[0] }}. Your request has been successfully submitted.
        </p>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-8 mb-8 text-left">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8 pb-8 border-b border-zinc-200 dark:border-zinc-800">
                <div>
                    <p class="text-sm text-zinc-500 mb-1">Order Number</p>
                    <p class="text-lg font-mono font-bold text-zinc-900 dark:text-white">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-sm text-zinc-500 mb-1">Date</p>
                    <p class="text-lg font-medium text-zinc-900 dark:text-white">{{ $order->created_at->format('M j, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-zinc-500 mb-1">Status</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-800">
                        Pending Review
                    </span>
                </div>
            </div>

            <h3 class="font-bold text-zinc-900 dark:text-white mb-6">Order Details</h3>
            
            <div class="space-y-6 mb-8">
                @foreach($order->items as $item)
                    <div class="flex gap-4">
                        <div class="w-16 h-16 shrink-0 bg-zinc-100 dark:bg-zinc-800 rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700">
                            @if($item->gemstone?->primaryImage)
                                <img src="{{ asset('storage/' . $item->gemstone->primaryImage->file_path) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <flux:icon.photo class="size-6 text-zinc-300" />
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-medium text-zinc-900 dark:text-white truncate">{{ $item->gemstone_title }}</h4>
                            <p class="text-sm text-zinc-500 mt-0.5">SKU: {{ $item->gemstone_sku }}</p>
                            @php
                                $currency = \App\Models\Currency::where('code', $order->currency_code)->first() ?? \App\Models\Currency::getDefault();
                            @endphp
                            <p class="font-mono font-bold text-zinc-900 dark:text-white mt-1">{{ $currency->format($currency->convertFromUsd($item->price_snapshot)) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-zinc-50 dark:bg-zinc-800/50 rounded-xl p-6">
                <h4 class="font-bold text-zinc-900 dark:text-white mb-2">What happens next?</h4>
                <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    Our team will review your order request to confirm gemstone availability and calculate the final shipping costs. We will contact you shortly at <strong>{{ $order->customer_email }}</strong> to arrange secure payment and shipping.
                </p>
            </div>
        </div>

        <flux:button variant="outline" href="{{ route('gemstones.index') }}">Continue Shopping</flux:button>
    </div>
</div>
