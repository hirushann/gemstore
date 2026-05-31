<div>
    {{-- Page Header --}}
    <div class="mb-8">
        <flux:heading size="2xl">Gemstone Catalogue</flux:heading>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-2">
            <flux:subheading>Discover our collection of fine natural gemstones.</flux:subheading>
            
            <div class="flex items-center gap-3">
                {{-- Mobile Filter Toggle --}}
                <div class="lg:hidden">
                    <flux:modal.trigger name="mobile-filters">
                        <flux:button icon="funnel" variant="outline">Filters</flux:button>
                    </flux:modal.trigger>
                </div>

                {{-- Sort --}}
                <flux:select wire:model.live="sortBy" class="w-48">
                    <flux:select.option value="newest">Newest Arrivals</flux:select.option>
                    <flux:select.option value="oldest">Oldest First</flux:select.option>
                    <flux:select.option value="price_asc">Price: Low to High</flux:select.option>
                    <flux:select.option value="price_desc">Price: High to Low</flux:select.option>
                    <flux:select.option value="carat_desc">Carat: High to Low</flux:select.option>
                    <flux:select.option value="carat_asc">Carat: Low to High</flux:select.option>
                    <flux:select.option value="ppc_asc">Price/Carat: Low to High</flux:select.option>
                    <flux:select.option value="ppc_desc">Price/Carat: High to Low</flux:select.option>
                </flux:select>
            </div>
        </div>
    </div>

    {{-- Active Filters --}}
    @if(count($activeFilters) > 0)
        <div class="flex flex-wrap items-center gap-2 mb-6 p-4 bg-zinc-50 dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <span class="text-sm font-medium text-zinc-500 mr-2">Active Filters:</span>
            @foreach($activeFilters as $filter)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-white dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700 shadow-sm">
                    {{ $filter['label'] }}
                    <button wire:click="removeFilter('{{ $filter['key'] }}', '{{ $filter['value'] }}')" class="hover:text-gem-600 focus:outline-none">
                        <flux:icon.x-mark class="size-3.5" />
                    </button>
                </span>
            @endforeach
            <button wire:click="clearAllFilters" class="ml-auto text-sm text-gem-600 hover:text-gem-700 font-medium">Clear All</button>
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8">
        
        {{-- ── DESKTOP SIDEBAR FILTERS ────────────────────────────────────── --}}
        <div class="hidden lg:block w-72 shrink-0 space-y-6">
            <div class="sticky top-24 max-h-[calc(100vh-8rem)] overflow-y-auto pr-4 space-y-6 scrollbar-thin scrollbar-thumb-zinc-200 dark:scrollbar-thumb-zinc-800">
                @include('livewire.public.catalogue.partials.filter-form')
            </div>
        </div>

        {{-- ── MAIN GRID ──────────────────────────────────────────────────── --}}
        <div class="flex-1 relative min-h-[400px]">
            
            {{-- Loading Overlay --}}
            <div wire:loading.delay.longer class="absolute inset-0 z-10 bg-white/60 dark:bg-zinc-950/60 backdrop-blur-sm rounded-xl flex items-center justify-center">
                <div class="flex flex-col items-center gap-3 text-gem-600">
                    <flux:icon.arrow-path class="size-8 animate-spin" />
                    <span class="font-medium text-sm">Loading gemstones...</span>
                </div>
            </div>

            @if($gemstones->isEmpty())
                <div class="text-center py-20 px-6 bg-zinc-50 dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800">
                    <flux:icon.sparkles class="size-12 mx-auto text-zinc-300 dark:text-zinc-700 mb-4" />
                    <h3 class="text-lg font-medium text-zinc-900 dark:text-zinc-100 mb-2">No gemstones found</h3>
                    <p class="text-zinc-500 max-w-sm mx-auto mb-6">Try adjusting your filters or search criteria to find what you're looking for.</p>
                    <flux:button wire:click="clearAllFilters" variant="primary">Clear All Filters</flux:button>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($gemstones as $gemstone)
                        <x-gemstone-card :gemstone="$gemstone" :currency="$currency" />
                    @endforeach
                </div>
                
                <div class="mt-10">
                    {{ $gemstones->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- ── MOBILE FILTER DRAWER ─────────────────────────────────────────── --}}
    <flux:modal name="mobile-filters" class="w-full max-w-sm" position="right">
        <div class="flex items-center justify-between px-5 py-4 border-b border-zinc-200 dark:border-zinc-800">
            <flux:heading size="lg">Filters</flux:heading>
            <flux:modal.close>
                <flux:button variant="ghost" icon="x-mark" size="sm" inset="top bottom" />
            </flux:modal.close>
        </div>
        <div class="p-5 h-[calc(100vh-140px)] overflow-y-auto space-y-6">
            @include('livewire.public.catalogue.partials.filter-form')
        </div>
        <div class="p-5 border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 absolute bottom-0 w-full flex justify-between">
            <flux:button wire:click="clearAllFilters" variant="ghost">Clear</flux:button>
            <flux:modal.close>
                <flux:button variant="primary">Apply & Close</flux:button>
            </flux:modal.close>
        </div>
    </flux:modal>
</div>
