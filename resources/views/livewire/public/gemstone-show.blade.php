<div>
    {{-- Breadcrumbs --}}
    <div class="mb-6">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('gemstones.index') }}">Gemstones</flux:breadcrumbs.item>
            @if($gemstone->category)
                <flux:breadcrumbs.item href="{{ route('gemstones.index', ['categories[]' => $gemstone->category_id]) }}">{{ $gemstone->category->name }}</flux:breadcrumbs.item>
            @endif
            <flux:breadcrumbs.item>{{ $gemstone->title }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    {{-- Top Section: Gallery & Summary --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 xl:gap-16">
        
        {{-- ── LEFT: GALLERY (Alpine.js) ──────────────────────────────────── --}}
        <div x-data="{ 
            activeMedia: 0, 
            isZoomOpen: false, 
            media: {{ Js::from($gemstone->media->map(fn($m) => ['type' => $m->type, 'url' => asset('storage/' . $m->file_path)])) }}
        }" class="space-y-4">
            
            {{-- Main Media Area --}}
            <div class="relative aspect-square bg-zinc-100 dark:bg-zinc-800 rounded-2xl overflow-hidden group border border-zinc-200 dark:border-zinc-800">
                <template x-if="media.length > 0">
                    <div>
                        <template x-if="media[activeMedia].type === 'image'">
                            <img :src="media[activeMedia].url" alt="{{ $gemstone->title }}" 
                                 @click="isZoomOpen = true"
                                 class="w-full h-full object-cover cursor-zoom-in transition-transform duration-500 hover:scale-105">
                        </template>
                        <template x-if="media[activeMedia].type === 'video'">
                            <video :src="media[activeMedia].url" controls class="w-full h-full object-cover"></video>
                        </template>
                    </div>
                </template>
                <template x-if="media.length === 0">
                    <div class="w-full h-full flex flex-col items-center justify-center text-zinc-400">
                        <flux:icon.photo class="size-16 mb-2 opacity-50" />
                        <span class="text-sm font-medium">No media available</span>
                    </div>
                </template>
            </div>

            {{-- Thumbnails Scroll Area --}}
            <template x-if="media.length > 1">
                <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-zinc-200 dark:scrollbar-thumb-zinc-800">
                    <template x-for="(item, index) in media" :key="index">
                        <button @click="activeMedia = index" 
                                :class="{'ring-2 ring-gem-500 border-transparent': activeMedia === index, 'border-zinc-200 dark:border-zinc-700 hover:border-gem-300': activeMedia !== index}"
                                class="relative shrink-0 w-20 h-20 rounded-xl overflow-hidden border bg-zinc-100 dark:bg-zinc-800 transition-all">
                            <template x-if="item.type === 'image'">
                                <img :src="item.url" class="w-full h-full object-cover">
                            </template>
                            <template x-if="item.type === 'video'">
                                <div class="w-full h-full flex items-center justify-center relative">
                                    <video :src="item.url" class="w-full h-full object-cover opacity-50"></video>
                                    <flux:icon.play-circle class="absolute size-6 text-white drop-shadow-md" />
                                </div>
                            </template>
                        </button>
                    </template>
                </div>
            </template>

            {{-- Zoom Modal --}}
            <div x-show="isZoomOpen" style="display: none"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm p-4 lg:p-10"
                 @keydown.escape.window="isZoomOpen = false">
                <button @click="isZoomOpen = false" class="absolute top-6 right-6 text-white/70 hover:text-white bg-white/10 hover:bg-white/20 p-2 rounded-full backdrop-blur-md transition-all">
                    <flux:icon.x-mark class="size-6" />
                </button>
                <img :src="media[activeMedia]?.url" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl" @click.away="isZoomOpen = false">
            </div>
        </div>

        {{-- ── RIGHT: PRODUCT SUMMARY ─────────────────────────────────────── --}}
        <div class="flex flex-col">
            <div class="mb-6 space-y-3">
                <div class="flex items-center justify-between gap-4">
                    <div class="text-sm font-medium text-gem-600 dark:text-gem-400 uppercase tracking-widest">
                        {{ $gemstone->category->name ?? 'Uncategorized' }}
                    </div>
                    <div class="text-xs font-mono text-zinc-400 bg-zinc-100 dark:bg-zinc-800 px-2 py-1 rounded-md border border-zinc-200 dark:border-zinc-700">
                        SKU: {{ $gemstone->sku }}
                    </div>
                </div>
                
                <h1 class="text-3xl lg:text-4xl font-bold text-zinc-900 dark:text-zinc-100 leading-tight">
                    {{ $gemstone->title }}
                </h1>

                <div class="flex flex-wrap gap-2 pt-2">
                    @if($gemstone->availability === 'sold')
                        <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider bg-zinc-800 text-white rounded-md">Sold</span>
                    @elseif($gemstone->availability === 'reserved')
                        <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-700 rounded-md">Reserved</span>
                    @else
                        <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider bg-gem-100 text-gem-700 rounded-md">Available</span>
                    @endif

                    @if($gemstone->is_new_arrival)
                        <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider bg-blue-100 text-blue-700 rounded-md">New Arrival</span>
                    @endif
                    @if($gemstone->is_investment_stone)
                        <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider bg-purple-100 text-purple-700 rounded-md">Investment Grade</span>
                    @endif
                </div>
            </div>

            {{-- Price Block --}}
            <div class="py-6 border-y border-zinc-200 dark:border-zinc-800 mb-6">
                <div class="flex items-end gap-4">
                    <div class="text-4xl font-mono font-bold text-zinc-900 dark:text-white">
                        {{ $currency->format($currency->convertFromUsd($gemstone->price)) }}
                    </div>
                    @if($gemstone->price_per_carat > 0)
                        <div class="text-sm text-zinc-500 mb-1 font-mono">
                            ({{ $currency->format($currency->convertFromUsd($gemstone->price_per_carat)) }} / ct)
                        </div>
                    @endif
                </div>
                <div class="mt-2 text-sm text-zinc-500">
                    <span class="font-medium text-zinc-700 dark:text-zinc-300">Weight:</span> {{ $gemstone->carat_weight }} Carats
                </div>
            </div>

            @if($gemstone->short_description)
                <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed mb-8">
                    {{ $gemstone->short_description }}
                </p>
            @endif

            {{-- CTAs --}}
            <div class="space-y-4 mb-8">
                @if($gemstone->availability === 'available')
                    <flux:button wire:click="addToCart" variant="primary" class="w-full h-12 text-base font-medium" icon="shopping-cart">Add to Cart</flux:button>
                @elseif($gemstone->availability === 'reserved')
                    <div class="w-full h-12 flex items-center justify-center bg-amber-50 text-amber-700 border border-amber-200 rounded-lg font-medium text-sm">
                        This gemstone is currently reserved. Contact us for waitlist.
                    </div>
                @else
                    <div class="w-full h-12 flex items-center justify-center bg-zinc-100 text-zinc-500 border border-zinc-200 rounded-lg font-medium text-sm">
                        This gemstone has been sold.
                    </div>
                @endif
                
                <flux:button variant="outline" href="{{ $whatsappLink }}" target="_blank" class="w-full h-12 text-base font-medium !text-[#25D366] !border-[#25D366]/30 hover:!bg-[#25D366]/5" icon="chat-bubble-oval-left-ellipsis">
                    Enquire via WhatsApp
                </flux:button>
            </div>

            {{-- Trust Cards --}}
            <div class="grid grid-cols-2 gap-4 mt-auto border-t border-zinc-200 dark:border-zinc-800 pt-8">
                <div class="flex items-start gap-3">
                    <flux:icon.shield-check class="size-6 text-gem-600 shrink-0" />
                    <div>
                        <h4 class="text-sm font-semibold text-zinc-900 dark:text-white">Certified Authentic</h4>
                        <p class="text-xs text-zinc-500 mt-0.5">Laboratory verified gemstones</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <flux:icon.truck class="size-6 text-gem-600 shrink-0" />
                    <div>
                        <h4 class="text-sm font-semibold text-zinc-900 dark:text-white">Secure Shipping</h4>
                        <p class="text-xs text-zinc-500 mt-0.5">Fully insured worldwide delivery</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Details & Description Area --}}
    <div class="mt-16 pt-16 border-t border-zinc-200 dark:border-zinc-800 grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        {{-- Specifications Table --}}
        <div class="lg:col-span-1">
            <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-6">Specifications</h2>
            <div class="border border-zinc-200 dark:border-zinc-800 rounded-xl overflow-hidden bg-white dark:bg-zinc-900 shadow-sm">
                <table class="w-full text-sm text-left">
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @php
                            $specs = [
                                'SKU' => $gemstone->sku,
                                'Category' => $gemstone->category?->name,
                                'Weight' => $gemstone->carat_weight ? $gemstone->carat_weight . ' ct' : null,
                                'Shape' => $gemstone->shape?->name,
                                'Dimensions' => $gemstone->dimensions,
                                'Origin' => $gemstone->origin?->name,
                                'Color' => $gemstone->basicColor?->name,
                                'Trade Color' => $gemstone->tradeColor?->name,
                                'Treatment' => $gemstone->treatment?->name,
                                'Clarity' => $gemstone->clarity?->name,
                                'Cut Grade' => $gemstone->cutGrade?->name,
                                'Certificate' => $gemstone->certificate?->name,
                                'Cert Number' => $gemstone->certificate_number,
                            ];
                        @endphp
                        @foreach($specs as $label => $val)
                            @if($val)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <th class="py-3 px-4 font-medium text-zinc-500 w-1/3 bg-zinc-50/50 dark:bg-zinc-900/50">{{ $label }}</th>
                                    <td class="py-3 px-4 font-medium text-zinc-900 dark:text-zinc-100">{{ $val }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Description --}}
        <div class="lg:col-span-2 prose prose-zinc dark:prose-invert max-w-none">
            <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-6 not-prose">Description</h2>
            @if($gemstone->description)
                <div class="text-zinc-600 dark:text-zinc-300 leading-relaxed">
                    {!! nl2br(e($gemstone->description)) !!}
                </div>
            @else
                <p class="text-zinc-400 italic">No detailed description provided for this gemstone.</p>
            @endif

            @if($gemstone->gemologist_notes)
                <div class="mt-8 p-6 bg-gem-50 dark:bg-gem-900/20 border border-gem-200 dark:border-gem-800 rounded-xl">
                    <h3 class="text-sm font-bold text-gem-800 dark:text-gem-300 uppercase tracking-widest mb-3 not-prose flex items-center gap-2">
                        <flux:icon.magnifying-glass-plus class="size-4" />
                        Gemologist's Notes
                    </h3>
                    <div class="text-sm text-gem-700 dark:text-gem-400">
                        {!! nl2br(e($gemstone->gemologist_notes)) !!}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Similar Gemstones --}}
    @if($similarGemstones && $similarGemstones->count() > 0)
        <div class="mt-20 pt-16 border-t border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-zinc-900 dark:text-white">Similar Gemstones</h2>
                <flux:button variant="ghost" href="{{ route('gemstones.index', ['categories[]' => $gemstone->category_id]) }}">View All →</flux:button>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($similarGemstones as $similar)
                    <x-gemstone-card :gemstone="$similar" :currency="$currency" />
                @endforeach
            </div>
        </div>
    @endif
</div>
