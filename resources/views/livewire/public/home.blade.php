<div class="flex flex-col gap-16 pb-20">
    {{-- Hero Section --}}
    <section class="relative -mt-8 -mx-4 sm:-mx-6 lg:-mx-8 h-[60vh] min-h-[500px] overflow-hidden">
        {{-- Background Image with Overlay --}}
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('img/hero_banner.png') }}" alt="Ceylon Natural Gems" class="w-full h-full object-cover object-center" />
            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/70 to-zinc-950/40 dark:from-zinc-950 dark:via-zinc-950/80 dark:to-zinc-950/50"></div>
        </div>

        {{-- Hero Content --}}
        <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center items-center text-center">
            <h1 class="text-4xl md:text-6xl font-serif font-bold text-white mb-6 drop-shadow-md">
                Discover Authentic <br> <span class="text-yellow-500">Ceylon Gems</span>
            </h1>
            <p class="text-lg md:text-xl text-zinc-300 max-w-2xl mb-10 drop-shadow-sm font-light">
                Unearth the rarest, ethically sourced, and certified natural gemstones directly from the finest mines of Sri Lanka.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <flux:button variant="primary" href="{{ route('gemstones.index') }}" class="px-8 py-3 text-lg bg-yellow-600 hover:bg-yellow-500 text-white border-none rounded-sm font-semibold tracking-wide shadow-lg">
                    Shop Collection
                </flux:button>
                <flux:button variant="outline" href="#categories" class="px-8 py-3 text-lg text-white border-zinc-500 hover:bg-zinc-800/50 backdrop-blur-sm rounded-sm">
                    Explore Categories
                </flux:button>
            </div>
        </div>
    </section>

    {{-- Value Proposition Section --}}
    <section class="container mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 py-10 px-6 bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm rounded-xl -mt-20 relative z-20">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="p-4 rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-500">
                    <flux:icon.check-badge class="size-8" />
                </div>
                <h3 class="text-lg font-bold">Certified Natural</h3>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Every stone comes with an internationally recognized authenticity certificate.</p>
            </div>
            <div class="flex flex-col items-center text-center gap-3 md:border-x border-zinc-200 dark:border-zinc-800">
                <div class="p-4 rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-500">
                    <flux:icon.globe-europe-africa class="size-8" />
                </div>
                <h3 class="text-lg font-bold">Direct from Mines</h3>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Ethically sourced directly from Ceylon to provide you with the best prices.</p>
            </div>
            <div class="flex flex-col items-center text-center gap-3">
                <div class="p-4 rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-500">
                    <flux:icon.truck class="size-8" />
                </div>
                <h3 class="text-lg font-bold">Worldwide Shipping</h3>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Secure, insured global delivery straight to your doorstep.</p>
            </div>
        </div>
    </section>

    {{-- Categories Section --}}
    <section id="categories" class="container mx-auto">
        <div class="flex items-end justify-between mb-8">
            <div>
                <flux:heading size="xl" class="font-serif">Shop by Category</flux:heading>
                <p class="text-zinc-500 mt-2">Explore our exquisite selection by gemstone type.</p>
            </div>
            <flux:button variant="subtle" href="{{ route('gemstones.index') }}" icon-trailing="arrow-right">View All</flux:button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @forelse($categories as $category)
                <a href="{{ route('gemstones.index', ['category' => $category->slug]) }}" class="group block relative overflow-hidden rounded-xl aspect-square bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 transition-all hover:border-yellow-500 dark:hover:border-yellow-600 hover:shadow-lg">
                    @if($category->image_url)
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-600">
                            <flux:icon.sparkles class="size-12" />
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900/80 via-zinc-900/20 to-transparent flex flex-col justify-end p-4">
                        <span class="text-white font-semibold tracking-wide drop-shadow-md">{{ $category->name }}</span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-8 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-900/50 rounded-xl border border-dashed border-zinc-300 dark:border-zinc-700">
                    No categories found.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Featured Gemstones --}}
    <section class="container mx-auto mt-8">
        <div class="flex items-end justify-between mb-8">
            <div>
                <flux:heading size="xl" class="font-serif">Featured Collection</flux:heading>
                <p class="text-zinc-500 mt-2">Hand-picked masterpieces for the discerning collector.</p>
            </div>
            <flux:button variant="subtle" href="{{ route('gemstones.index') }}" icon-trailing="arrow-right">Shop All</flux:button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredGemstones as $gemstone)
                <a href="{{ route('gemstones.show', $gemstone->slug) }}" class="group block bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl overflow-hidden hover:shadow-xl hover:border-yellow-500/50 transition-all duration-300">
                    <div class="aspect-square bg-zinc-100 dark:bg-zinc-800 relative overflow-hidden">
                        @if($gemstone->is_featured)
                            <div class="absolute top-2 left-2 z-10 bg-yellow-500 text-white text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded shadow-sm">Featured</div>
                        @elseif($gemstone->is_new_arrival)
                            <div class="absolute top-2 left-2 z-10 bg-blue-500 text-white text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded shadow-sm">New</div>
                        @endif

                        @if($gemstone->thumbnail_url)
                            <img src="{{ $gemstone->thumbnail_url }}" alt="{{ $gemstone->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                                <flux:icon.photo class="size-12" />
                            </div>
                        @endif
                        
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors duration-300"></div>
                    </div>
                    <div class="p-5 flex flex-col gap-2">
                        <div class="text-xs text-zinc-500 font-medium uppercase tracking-wider">{{ $gemstone->category?->name ?? 'Uncategorized' }}</div>
                        <h3 class="font-medium text-zinc-900 dark:text-zinc-100 line-clamp-2 group-hover:text-yellow-600 dark:group-hover:text-yellow-500 transition-colors">
                            {{ $gemstone->title }}
                        </h3>
                        <div class="mt-auto pt-2 flex items-center justify-between">
                            <div class="font-bold text-lg text-zinc-900 dark:text-white">
                                {{ $gemstone->formatted_price }}
                            </div>
                            <div class="text-sm font-medium text-zinc-500">
                                {{ number_format($gemstone->carat_weight, 2) }} ct
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-900/50 rounded-xl border border-dashed border-zinc-300 dark:border-zinc-700">
                    <flux:icon.sparkles class="size-8 mx-auto mb-3 text-zinc-400" />
                    <p>Our collection is currently being updated.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Trust Section --}}
    <section class="mt-10 -mx-4 sm:-mx-6 lg:-mx-8 bg-zinc-950 text-white py-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
        <div class="container mx-auto max-w-4xl text-center relative z-10">
            <h2 class="text-3xl md:text-4xl font-serif font-bold mb-6 text-yellow-500">Uncompromising Quality</h2>
            <p class="text-lg text-zinc-300 leading-relaxed mb-10 font-light">
                For generations, Ceylon Natural Gems has provided the world's most exquisite unheated sapphires, vibrant rubies, and rare investment stones. We combine traditional mining heritage with modern gemological certification to ensure that every piece you acquire is a masterpiece of nature.
            </p>
            <flux:button variant="outline" href="{{ route('gemstones.index') }}" class="px-8 py-3 text-lg border-yellow-500 text-yellow-500 hover:bg-yellow-500 hover:text-zinc-950 rounded-sm">
                View Full Collection
            </flux:button>
        </div>
    </section>
</div>
