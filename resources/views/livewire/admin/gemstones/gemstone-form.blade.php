<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.gemstones.index') }}">Gemstones</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $isEditing ? 'Edit' : 'Create' }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">{{ $isEditing ? 'Edit Gemstone' : 'Add New Gemstone' }}</flux:heading>
            <flux:subheading>{{ $isEditing ? ($gemstone->title ?? '') : 'Fill in the details below to add a new gemstone.' }}</flux:subheading>
        </div>
    </x-slot:header>

    <x-slot:actions>
        <flux:button variant="ghost" href="{{ route('admin.gemstones.index') }}">Cancel</flux:button>
        <flux:button variant="primary" icon="check" wire:click="save" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="save">{{ $isEditing ? 'Save Changes' : 'Create Gemstone' }}</span>
            <span wire:loading wire:target="save">Saving...</span>
        </flux:button>
    </x-slot:actions>

    @if($isEditing && $status === 'published')
        @if(! $existingMedia || $existingMedia->count() === 0)
            <div class="mb-6">
                <flux:callout variant="danger" icon="exclamation-triangle" heading="Missing Images">
                    This gemstone is published but has no images. Please add images to the Media tab.
                </flux:callout>
            </div>
        @endif
        @if(! $meta_title || ! $meta_description)
            <div class="mb-6">
                <flux:callout variant="warning" icon="magnifying-glass" heading="Missing SEO Meta Data">
                    This gemstone is published but is missing a meta title or description. Please update the SEO tab.
                </flux:callout>
            </div>
        @endif
    @endif

    <form wire:submit="save">
        <flux:tab.group>
            <flux:tabs wire:model="tab" variant="segmented" class="mb-6">
            <flux:tab name="basic">Basic Info</flux:tab>
            <flux:tab name="pricing">Pricing</flux:tab>
            <flux:tab name="details">Gem Details</flux:tab>
            <flux:tab name="media">Media @if($existingMedia && $existingMedia->count()) <flux:badge size="sm">{{ $existingMedia->count() }}</flux:badge> @endif</flux:tab>
            <flux:tab name="seo">SEO</flux:tab>
            <flux:tab name="recommendations">Recommendations @if(count($recommendedIds)) <flux:badge size="sm">{{ count($recommendedIds) }}</flux:badge> @endif</flux:tab>
        </flux:tabs>

        {{-- ── TAB: BASIC INFO ──────────────────────────────────────────────── --}}
        <flux:tab.panel name="basic">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <flux:input
                        wire:model.live.debounce.400ms="title"
                        label="Title"
                        placeholder="e.g. Burma No-Heat Blue Sapphire — 5.32ct Oval"
                        required
                        description="The public-facing name of the gemstone." />

                    <div class="flex gap-3 items-end">
                        <flux:input
                            wire:model="slug"
                            label="Slug"
                            placeholder="auto-generated-from-title"
                            class="flex-1 font-mono text-sm"
                            description="URL-friendly identifier. Auto-generated from title on create." />
                        <flux:button size="sm" variant="ghost" type="button"
                            wire:click="$set('slug', '{{ Illuminate\Support\Str::slug($title) }}')">
                            Regenerate
                        </flux:button>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <flux:input wire:model="sku" label="SKU" placeholder="e.g. SAP-BM-001" description="Unique stock-keeping unit." />
                        <flux:select wire:model="category_id" label="Category" placeholder="Select category...">
                            <flux:select.option value="">— No Category —</flux:select.option>
                            @foreach($categories->whereNull('parent_id') as $cat)
                                <flux:select.option value="{{ $cat->id }}">{{ $cat->name }}</flux:select.option>
                                @foreach($categories->where('parent_id', $cat->id) as $child)
                                    <flux:select.option value="{{ $child->id }}">— {{ $child->name }}</flux:select.option>
                                @endforeach
                            @endforeach
                        </flux:select>
                    </div>

                    <flux:textarea wire:model="short_description" label="Short Description" rows="3"
                        placeholder="One or two sentence summary for listing cards..." />

                    <div>
                        <flux:label>Full Description</flux:label>
                        <div class="mt-2">
                            <flux:textarea wire:model="description" rows="8"
                                placeholder="Full HTML description. Supports basic formatting." class="font-mono text-sm" />
                        </div>
                        <flux:error name="description" />
                    </div>
                </div>

                <div class="space-y-6">
                    <flux:card>
                        <flux:heading size="sm" class="mb-4">Status & Visibility</flux:heading>

                        <div class="space-y-4">
                            <flux:select wire:model="status" label="Status">
                                <flux:select.option value="draft">Draft</flux:select.option>
                                <flux:select.option value="published">Published</flux:select.option>
                                <flux:select.option value="archived">Archived</flux:select.option>
                            </flux:select>

                            <flux:select wire:model="availability" label="Availability">
                                <flux:select.option value="available">Available</flux:select.option>
                                <flux:select.option value="reserved">Reserved</flux:select.option>
                                <flux:select.option value="sold">Sold</flux:select.option>
                            </flux:select>
                        </div>
                    </flux:card>

                    <flux:card>
                        <flux:heading size="sm" class="mb-4">Labels & Flags</flux:heading>
                        <div class="space-y-3">
                            <flux:checkbox wire:model="is_featured" label="Featured gemstone" description="Shown on homepage & featured sections." />
                            <flux:checkbox wire:model="is_new_arrival" label="New arrival" description="Display a 'New' badge." />
                            <flux:checkbox wire:model="is_investment_stone" label="Investment stone" description="Highlight as a premium investment." />
                        </div>
                    </flux:card>
                </div>
            </div>
        </flux:tab.panel>

        {{-- ── TAB: PRICING ────────────────────────────────────────────────── --}}
        <flux:tab.panel name="pricing">
            <div class="max-w-2xl space-y-6">
                <div class="grid grid-cols-2 gap-6">
                    <flux:input
                        wire:model.live="price"
                        type="number"
                        step="0.01"
                        min="0"
                        label="Price (USD)"
                        placeholder="0.00"
                        icon="currency-dollar" />

                    <flux:input
                        wire:model.live="carat_weight"
                        type="number"
                        step="0.001"
                        min="0"
                        label="Carat Weight"
                        placeholder="0.000"
                        description="Weight in carats (ct)." />
                </div>

                <flux:card class="bg-gem-50 dark:bg-gem-950/30 border-gem-200 dark:border-gem-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <flux:label>Price per Carat (auto-calculated)</flux:label>
                            <flux:subheading size="sm">Automatically computed from Price ÷ Carat Weight.</flux:subheading>
                        </div>
                        <div class="text-2xl font-bold text-gem-700 dark:text-gem-300">
                            @if($price_per_carat)
                                ${{ number_format((float) $price_per_carat, 2) }}/ct
                            @else
                                <span class="text-zinc-400 text-lg font-normal">—</span>
                            @endif
                        </div>
                    </div>
                </flux:card>

                <flux:input
                    wire:model="dimensions"
                    label="Dimensions"
                    placeholder="e.g. 10.8 x 8.6 x 6.1 mm"
                    description="Physical dimensions of the stone." />
            </div>
        </flux:tab.panel>

        {{-- ── TAB: GEM DETAILS ────────────────────────────────────────────── --}}
        <flux:tab.panel name="details">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <flux:select wire:model="shape_id" label="Shape" placeholder="Select shape...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($shapes as $shape)
                        <flux:select.option value="{{ $shape->id }}">{{ $shape->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model.live="basic_color_id" label="Basic Color" placeholder="Select basic color...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($basicColors as $color)
                        <flux:select.option value="{{ $color->id }}">{{ $color->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="trade_color_id" label="Trade Color" placeholder="Select trade color..." :disabled="!$basic_color_id">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($filteredTradeColors as $tc)
                        <flux:select.option value="{{ $tc->id }}">{{ $tc->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="origin_id" label="Origin" placeholder="Select origin...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($origins as $origin)
                        <flux:select.option value="{{ $origin->id }}">{{ $origin->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="location_id" label="Current Location" placeholder="Select location...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($locations as $location)
                        <flux:select.option value="{{ $location->id }}">{{ $location->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="treatment_id" label="Treatment" placeholder="Select treatment...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($treatments as $treatment)
                        <flux:select.option value="{{ $treatment->id }}">{{ $treatment->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="clarity_id" label="Clarity" placeholder="Select clarity...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($clarities as $clarity)
                        <flux:select.option value="{{ $clarity->id }}">{{ $clarity->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="cut_grade_id" label="Cut Grade" placeholder="Select cut grade...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($cutGrades as $grade)
                        <flux:select.option value="{{ $grade->id }}">{{ $grade->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="selection_type_id" label="Selection Type" placeholder="Select type...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($selectionTypes as $type)
                        <flux:select.option value="{{ $type->id }}">{{ $type->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="certificate_id" label="Certificate / Lab" placeholder="Select lab...">
                    <flux:select.option value="">— None —</flux:select.option>
                    @foreach($certificates as $cert)
                        <flux:select.option value="{{ $cert->id }}">{{ $cert->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input wire:model="certificate_number" label="Certificate Number" placeholder="e.g. GRS2024-001234" />
            </div>

            <div class="mt-6">
                <flux:textarea wire:model="gemologist_notes" label="Gemologist Notes" rows="5"
                    placeholder="Internal technical notes about the stone — inclusions, fluorescence, treatment evidence, etc." />
            </div>
        </flux:tab.panel>

        {{-- ── TAB: MEDIA ──────────────────────────────────────────────────── --}}
        <flux:tab.panel name="media">
            @if(! $isEditing)
                <flux:callout icon="information-circle" color="blue">
                    Save the gemstone first, then come back to upload images.
                </flux:callout>
            @else
                {{-- Upload New Images --}}
                <flux:card class="mb-6">
                    <flux:heading size="sm" class="mb-3">Upload Images</flux:heading>
                    <div class="space-y-4">
                        <input type="file" wire:model="mediaFiles" multiple accept="image/*"
                            class="block w-full text-sm text-zinc-700 dark:text-zinc-300
                                   file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                   file:text-sm file:font-medium file:cursor-pointer
                                   file:bg-gem-50 file:text-gem-700
                                   hover:file:bg-gem-100
                                   dark:file:bg-gem-950/50 dark:file:text-gem-300" />
                        <div wire:loading wire:target="mediaFiles" class="flex items-center gap-2 text-sm text-zinc-500">
                            <svg class="animate-spin size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            Preparing files...
                        </div>
                        @error('mediaFiles.*') <flux:error>{{ $message }}</flux:error> @enderror
                        <flux:button type="button" wire:click="uploadMedia" variant="primary" icon="arrow-up-tray"
                            wire:loading.attr="disabled" wire:target="uploadMedia">
                            <span wire:loading.remove wire:target="uploadMedia">Upload Images</span>
                            <span wire:loading wire:target="uploadMedia">Uploading...</span>
                        </flux:button>
                    </div>
                </flux:card>

                {{-- Existing Media Gallery --}}
                @if($existingMedia && $existingMedia->count())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($existingMedia as $media)
                            <div wire:key="media-{{ $media->id }}" class="group relative rounded-lg overflow-hidden border-2 transition-all
                                {{ $media->is_primary ? 'border-gem-500 dark:border-gem-400' : 'border-zinc-200 dark:border-zinc-700 hover:border-zinc-400' }}">
                                <img src="{{ $media->url }}" alt="{{ $media->alt_text }}"
                                     class="w-full aspect-square object-cover" />

                                @if($media->is_primary)
                                    <div class="absolute top-2 left-2">
                                        <flux:badge color="purple" size="sm">Primary</flux:badge>
                                    </div>
                                @endif

                                {{-- Hover overlay with actions --}}
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-2 p-2">
                                    @if(! $media->is_primary)
                                        <flux:button size="xs" variant="filled" type="button"
                                            wire:click="setPrimaryMedia({{ $media->id }})">
                                            Set Primary
                                        </flux:button>
                                    @endif
                                    <flux:button size="xs" variant="danger" type="button"
                                        wire:click="removeMedia({{ $media->id }})"
                                        wire:confirm="Remove this image?">
                                        Remove
                                    </flux:button>
                                </div>

                                {{-- Alt text --}}
                                <div class="p-2 bg-white dark:bg-zinc-900">
                                    <input type="text"
                                        value="{{ $media->alt_text }}"
                                        wire:change="updateAltText({{ $media->id }}, $event.target.value)"
                                        placeholder="Alt text..."
                                        class="w-full text-xs border-0 bg-transparent text-zinc-600 dark:text-zinc-400 focus:outline-none focus:ring-1 focus:ring-gem-500 rounded px-1 py-0.5" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16 text-zinc-500">
                        <flux:icon.photo class="size-12 mx-auto text-zinc-300 mb-3" />
                        <p>No images yet. Upload some above.</p>
                    </div>
                @endif
            @endif
        </flux:tab.panel>

        {{-- ── TAB: SEO ─────────────────────────────────────────────────────── --}}
        <flux:tab.panel name="seo">
            <div class="max-w-2xl space-y-6">
                <flux:input
                    wire:model="meta_title"
                    label="Meta Title"
                    placeholder="Leave blank to use the gemstone title"
                    description="Recommended: 50–60 characters." />

                <flux:textarea
                    wire:model="meta_description"
                    label="Meta Description"
                    rows="4"
                    placeholder="Leave blank to auto-generate from short description."
                    description="Recommended: 150–160 characters." />

                <flux:input
                    wire:model="canonical_url"
                    label="Canonical URL"
                    placeholder="https://..."
                    description="Only set if this gemstone has a canonical URL different from its default URL." />

                {{-- Live Preview --}}
                <flux:card class="bg-zinc-50 dark:bg-zinc-800/50">
                    <flux:heading size="sm" class="mb-3 text-zinc-500">Search Engine Preview</flux:heading>
                    <div class="space-y-1">
                        <div class="text-xs text-zinc-400">gemstone.test/gemstones/{{ $slug ?: 'your-slug' }}</div>
                        <div class="text-blue-600 dark:text-blue-400 text-lg font-medium leading-tight line-clamp-1">
                            {{ $meta_title ?: $title ?: 'Your Gemstone Title' }}
                        </div>
                        <div class="text-sm text-zinc-600 dark:text-zinc-400 line-clamp-2">
                            {{ $meta_description ?: $short_description ?: 'Your meta description will appear here...' }}
                        </div>
                    </div>
                </flux:card>
            </div>
        </flux:tab.panel>

        {{-- ── TAB: RECOMMENDATIONS ────────────────────────────────────────── --}}
        <flux:tab.panel name="recommendations">
            <div class="max-w-2xl space-y-6">
                <flux:heading size="sm">Recommended Gemstones</flux:heading>
                <flux:subheading>Select related gemstones to show as recommendations on this gemstone's page.</flux:subheading>

                {{-- Search --}}
                <div x-data="{ open: false }" class="relative">
                    <flux:input
                        wire:model.live.debounce.300ms="recommendationSearch"
                        placeholder="Search by title or SKU..."
                        icon="magnifying-glass"
                        x-on:focus="open = true"
                        x-on:click.outside="open = false" />

                    @if(count($recommendationResults) > 0)
                        <div x-show="open" class="absolute z-20 w-full mt-1 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg shadow-xl overflow-hidden">
                            @foreach($recommendationResults as $result)
                                <button type="button"
                                    wire:click="addRecommendation({{ $result['id'] }})"
                                    x-on:click="open = false"
                                    class="w-full flex items-center justify-between px-4 py-3 text-sm hover:bg-gem-50 dark:hover:bg-gem-950/30 transition-colors text-left">
                                    <div>
                                        <div class="font-medium">{{ $result['title'] }}</div>
                                        <div class="text-xs text-zinc-500">{{ $result['sku'] }} · {{ $result['carat_weight'] }} ct</div>
                                    </div>
                                    <flux:icon.plus class="size-4 text-gem-600" />
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Selected recommendations --}}
                @if($recommendedGemstones->count())
                    <div class="space-y-2">
                        @foreach($recommendedGemstones as $rec)
                            <div class="flex items-center justify-between p-3 bg-zinc-50 dark:bg-zinc-800 rounded-lg border border-zinc-200 dark:border-zinc-700">
                                <div>
                                    <div class="text-sm font-medium">{{ $rec->title }}</div>
                                    <div class="text-xs text-zinc-500">{{ $rec->sku }} · {{ $rec->carat_weight }} ct</div>
                                </div>
                                <flux:button size="xs" variant="ghost" icon="x-mark" type="button"
                                    wire:click="removeRecommendation('{{ $rec->id }}')">
                                </flux:button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10 text-zinc-500 text-sm border border-dashed border-zinc-300 dark:border-zinc-700 rounded-lg">
                        No recommendations added yet.
                    </div>
                @endif
            </div>
        </flux:tab.panel>
        </flux:tab.group>
    </form>
</div>
