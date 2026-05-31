@props(['gemstone', 'currency'])

<a href="{{ route('gemstones.show', $gemstone->slug) }}" class="group flex flex-col bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden hover:shadow-lg hover:border-gem-300 dark:hover:border-gem-700 transition-all duration-300">
    
    {{-- Image Container --}}
    <div class="aspect-square relative bg-zinc-100 dark:bg-zinc-800 overflow-hidden">
        @if($gemstone->primaryImage)
            <img src="{{ asset('storage/' . $gemstone->primaryImage->file_path) }}" 
                 alt="{{ $gemstone->title }}" 
                 class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" loading="lazy">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <flux:icon.photo class="size-10 text-zinc-300" />
            </div>
        @endif
        
        {{-- Badges --}}
        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if($gemstone->is_new_arrival)
                <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-gem-100 text-gem-700 rounded-md backdrop-blur-md bg-opacity-90">New</span>
            @endif
            @if($gemstone->is_investment_stone)
                <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-purple-100 text-purple-700 rounded-md backdrop-blur-md bg-opacity-90">Investment</span>
            @endif
            @if($gemstone->availability === 'sold')
                <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-zinc-800 text-white rounded-md backdrop-blur-md bg-opacity-90">Sold</span>
            @elseif($gemstone->availability === 'reserved')
                <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-700 rounded-md backdrop-blur-md bg-opacity-90">Reserved</span>
            @endif
        </div>
    </div>

    {{-- Details --}}
    <div class="p-4 flex flex-col flex-1">
        <div class="flex justify-between items-start gap-2 mb-1">
            <div class="text-xs font-medium text-gem-600 dark:text-gem-400">{{ $gemstone->category->name ?? 'Uncategorized' }}</div>
            <div class="text-[10px] font-mono text-zinc-400">{{ $gemstone->sku }}</div>
        </div>
        <h3 class="font-medium text-zinc-900 dark:text-zinc-100 leading-tight mb-2 group-hover:text-gem-600 transition-colors">{{ $gemstone->title }}</h3>
        
        <div class="mt-auto pt-4 flex items-end justify-between">
            <div>
                <div class="text-xs text-zinc-500 mb-0.5">
                    {{ number_format($gemstone->carat_weight, 2) }} ct 
                    @if($gemstone->basicColor) • {{ $gemstone->basicColor->name }} @endif
                </div>
                <div class="font-mono font-bold text-lg text-zinc-900 dark:text-zinc-100">
                    {{ $currency->format($currency->convertFromUsd($gemstone->price)) }}
                </div>
            </div>
        </div>
    </div>
</a>
