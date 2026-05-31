<div class="space-y-6">
    {{-- Search --}}
    <div>
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search by name or SKU..." icon="magnifying-glass" />
    </div>

    <flux:separator />

    {{-- Special Filters --}}
    <div class="space-y-3">
        <flux:checkbox wire:model.live="is_new_arrival" label="New Arrivals" />
        <flux:checkbox wire:model.live="is_featured" label="Featured Stones" />
        <flux:checkbox wire:model.live="is_investment_stone" label="Investment Grade" />
    </div>

    <flux:separator />

    {{-- Category --}}
    @if(count($lookups['categories']) > 0)
        <div>
            <flux:heading size="sm" class="mb-3">Category</flux:heading>
            <div class="space-y-2">
                @foreach($lookups['categories'] as $cat)
                    <flux:checkbox wire:model.live="categories" value="{{ $cat->id }}" label="{{ $cat->name }}" />
                @endforeach
            </div>
        </div>
        <flux:separator />
    @endif

    {{-- Price Range --}}
    <div>
        <flux:heading size="sm" class="mb-3">Price ({{ $currency->code }})</flux:heading>
        <div class="flex items-center gap-2">
            <flux:input wire:model.live.debounce.500ms="price_min" type="number" placeholder="Min" class="w-full" />
            <span class="text-zinc-400">-</span>
            <flux:input wire:model.live.debounce.500ms="price_max" type="number" placeholder="Max" class="w-full" />
        </div>
    </div>

    <flux:separator />

    {{-- Carat Range --}}
    <div>
        <flux:heading size="sm" class="mb-3">Carat Weight</flux:heading>
        <div class="flex items-center gap-2">
            <flux:input wire:model.live.debounce.500ms="carat_min" type="number" step="0.1" placeholder="Min" class="w-full" />
            <span class="text-zinc-400">-</span>
            <flux:input wire:model.live.debounce.500ms="carat_max" type="number" step="0.1" placeholder="Max" class="w-full" />
        </div>
    </div>

    <flux:separator />

    {{-- Shapes --}}
    @if(count($lookups['shapes']) > 0)
        <div>
            <flux:heading size="sm" class="mb-3">Shape</flux:heading>
            <div class="space-y-2 max-h-48 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-zinc-200">
                @foreach($lookups['shapes'] as $shape)
                    <flux:checkbox wire:model.live="shapes" value="{{ $shape->id }}" label="{{ $shape->name }}" />
                @endforeach
            </div>
        </div>
        <flux:separator />
    @endif

    {{-- Colors --}}
    @if(count($lookups['basic_colors']) > 0)
        <div>
            <flux:heading size="sm" class="mb-3">Color</flux:heading>
            <div class="flex flex-wrap gap-2">
                @foreach($lookups['basic_colors'] as $color)
                    <label class="cursor-pointer group">
                        <input type="checkbox" wire:model.live="basic_colors" value="{{ $color->id }}" class="peer sr-only">
                        <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 peer-checked:border-gem-500 peer-checked:ring-1 peer-checked:ring-gem-500 transition-all hover:bg-zinc-50 dark:hover:bg-zinc-700">
                            @if($color->hex_code)
                                <span class="w-3 h-3 rounded-full shadow-inner border border-zinc-200" style="background-color: {{ $color->hex_code }}"></span>
                            @endif
                            <span class="text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ $color->name }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>
        <flux:separator />
    @endif

    {{-- Accordions for remaining filters to save space --}}
    <flux:accordion transition>
        @if(count($lookups['trade_colors']) > 0)
            <flux:accordion.item>
                <flux:accordion.heading>Trade Color</flux:accordion.heading>
                <flux:accordion.content>
                    <div class="space-y-2 max-h-48 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-zinc-200">
                        @foreach($lookups['trade_colors'] as $tc)
                            <flux:checkbox wire:model.live="trade_colors" value="{{ $tc->id }}" label="{{ $tc->name }}" />
                        @endforeach
                    </div>
                </flux:accordion.content>
            </flux:accordion.item>
        @endif

        @if(count($lookups['origins']) > 0)
            <flux:accordion.item>
                <flux:accordion.heading>Origin</flux:accordion.heading>
                <flux:accordion.content>
                    <div class="space-y-2 max-h-48 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-zinc-200">
                        @foreach($lookups['origins'] as $origin)
                            <flux:checkbox wire:model.live="origins" value="{{ $origin->id }}" label="{{ $origin->name }}" />
                        @endforeach
                    </div>
                </flux:accordion.content>
            </flux:accordion.item>
        @endif

        @if(count($lookups['treatments']) > 0)
            <flux:accordion.item>
                <flux:accordion.heading>Treatment</flux:accordion.heading>
                <flux:accordion.content>
                    <div class="space-y-2 max-h-48 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-zinc-200">
                        @foreach($lookups['treatments'] as $treatment)
                            <flux:checkbox wire:model.live="treatments" value="{{ $treatment->id }}" label="{{ $treatment->name }}" />
                        @endforeach
                    </div>
                </flux:accordion.content>
            </flux:accordion.item>
        @endif

        @if(count($lookups['certificates']) > 0)
            <flux:accordion.item>
                <flux:accordion.heading>Certificate / Lab</flux:accordion.heading>
                <flux:accordion.content>
                    <div class="space-y-2 max-h-48 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-zinc-200">
                        @foreach($lookups['certificates'] as $cert)
                            <flux:checkbox wire:model.live="certificates" value="{{ $cert->id }}" label="{{ $cert->name }}" />
                        @endforeach
                    </div>
                </flux:accordion.content>
            </flux:accordion.item>
        @endif

        @if(count($lookups['clarities']) > 0)
            <flux:accordion.item>
                <flux:accordion.heading>Clarity</flux:accordion.heading>
                <flux:accordion.content>
                    <div class="space-y-2 max-h-48 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-zinc-200">
                        @foreach($lookups['clarities'] as $clarity)
                            <flux:checkbox wire:model.live="clarities" value="{{ $clarity->id }}" label="{{ $clarity->name }}" />
                        @endforeach
                    </div>
                </flux:accordion.content>
            </flux:accordion.item>
        @endif
        
        @if(count($lookups['cut_grades']) > 0)
            <flux:accordion.item>
                <flux:accordion.heading>Cut Grade</flux:accordion.heading>
                <flux:accordion.content>
                    <div class="space-y-2 max-h-48 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-zinc-200">
                        @foreach($lookups['cut_grades'] as $cut)
                            <flux:checkbox wire:model.live="cut_grades" value="{{ $cut->id }}" label="{{ $cut->name }}" />
                        @endforeach
                    </div>
                </flux:accordion.content>
            </flux:accordion.item>
        @endif

        <flux:accordion.item>
            <flux:accordion.heading>Availability</flux:accordion.heading>
            <flux:accordion.content>
                <div class="space-y-2">
                    <flux:checkbox wire:model.live="availability" value="available" label="Available" />
                    <flux:checkbox wire:model.live="availability" value="reserved" label="Reserved" />
                    <flux:checkbox wire:model.live="availability" value="sold" label="Sold" />
                </div>
            </flux:accordion.content>
        </flux:accordion.item>
    </flux:accordion>
</div>
