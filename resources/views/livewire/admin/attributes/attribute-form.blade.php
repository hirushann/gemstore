<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.attributes.index') }}">Attributes</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $isEditing ? 'Edit' : 'Create' }} {{ $config['label'] }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">{{ $isEditing ? 'Edit' : 'Add New' }} {{ $config['label'] }}</flux:heading>
            <flux:subheading>Fill in the details below to {{ $isEditing ? 'update' : 'add a new' }} {{ strtolower($config['label']) }}.</flux:subheading>
        </div>
    </x-slot:header>

    <x-slot:actions>
        <flux:button variant="ghost" href="{{ route('admin.attributes.index') }}">Cancel</flux:button>
        <flux:button variant="primary" icon="check" wire:click="save" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="save">{{ $isEditing ? 'Save Changes' : $config['addLabel'] }}</span>
            <span wire:loading wire:target="save">Saving...</span>
        </flux:button>
    </x-slot:actions>

    <form wire:submit="save">
        <flux:card>
            <div class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model.live.debounce.400ms="name" label="Name *" placeholder="Name" required />
                    
                    <div class="flex gap-2 items-end">
                        <flux:input wire:model="slug" label="Slug" placeholder="auto-generated" class="font-mono flex-1" />
                        <flux:button type="button" size="sm" variant="ghost"
                            wire:click="$set('slug', '{{ \Illuminate\Support\Str::slug($name) }}')">↺</flux:button>
                    </div>
                </div>

                {{-- Group-specific extra fields --}}
                @if($group === 'basic_colors')
                    <div class="flex items-end gap-3">
                        <flux:input wire:model="hex_code" label="Hex Code" placeholder="#1a3a8f" class="flex-1 font-mono" />
                        @if($hex_code)
                            <div class="w-10 h-10 rounded-lg border border-zinc-300 dark:border-zinc-600 mb-0.5 shrink-0"
                                 style="background-color: {{ $hex_code }}"></div>
                        @endif
                    </div>
                @elseif($group === 'trade_colors')
                    <flux:select wire:model="basic_color_id" label="Basic Color *">
                        <flux:select.option value="">— Select Basic Color —</flux:select.option>
                        @foreach($basicColors as $bc)
                            <flux:select.option value="{{ $bc->id }}">{{ $bc->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                @elseif($group === 'origins')
                    <flux:input wire:model="country_code" label="Country Code" placeholder="e.g. MM" class="uppercase font-mono" maxlength="10" />
                @elseif($group === 'treatments')
                    <flux:input wire:model="short_code" label="Short Code" placeholder="e.g. NH" class="font-mono uppercase" />
                    <flux:textarea wire:model="description" label="Description" rows="3" placeholder="Brief explanation of this treatment..." />
                @elseif($group === 'certificates')
                    <flux:input wire:model="full_name" label="Full Lab Name" placeholder="e.g. GemResearch Swisslab" />
                    <flux:input wire:model="website_url" type="url" label="Website URL" placeholder="https://..." />
                @elseif($group === 'clarities')
                    <flux:input wire:model="short_code" label="Short Code" placeholder="e.g. EC" class="font-mono uppercase" />
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model="sort_order" type="number" min="0" label="Sort Order" />
                    <div class="flex items-end pb-1">
                        <flux:checkbox wire:model="is_active" label="Active (visible on site)" />
                    </div>
                </div>

            </div>
        </flux:card>
    </form>
</div>
