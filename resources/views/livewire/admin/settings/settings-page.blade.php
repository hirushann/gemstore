<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Settings</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>
    <x-slot:header>
        <div><flux:heading size="xl">Settings</flux:heading><flux:subheading>Manage global site configuration.</flux:subheading></div>
    </x-slot:header>
    <x-slot:actions>
        <flux:button variant="primary" icon="check" wire:click="save" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="save">Save All Settings</span>
            <span wire:loading wire:target="save">Saving...</span>
        </flux:button>
    </x-slot:actions>

    <flux:tabs variant="segmented" class="mb-6">
        <flux:tab name="general">General</flux:tab>
        <flux:tab name="contact">Contact & Commerce</flux:tab>
        <flux:tab name="seo">SEO</flux:tab>
        <flux:tab name="social">Social</flux:tab>
        <flux:tab name="technical">Technical</flux:tab>
    </flux:tabs>

    {{-- ── GENERAL ──────────────────────────────────────────────────────────── --}}
    <flux:tab.panel name="general">
        <div class="max-w-2xl space-y-6">
            <flux:card>
                <flux:heading size="sm" class="mb-4">Site Identity</flux:heading>
                <div class="space-y-4">
                    <flux:input wire:model="site_name" label="Site Name *" placeholder="e.g. Gemstone Catalogue" />
                    <flux:input wire:model="admin_email" type="email" label="Admin Notification Email *"
                        placeholder="admin@example.com" description="Internal alerts and system notifications are sent here." />

                    <div>
                        <flux:label>Site Logo</flux:label>
                        <div class="mt-2 flex items-center gap-4">
                            @if($logo_file)
                                <img src="{{ $logo_file->temporaryUrl() }}" class="h-12 w-auto rounded border border-zinc-200" />
                            @elseif($logo_current)
                                <img src="{{ asset('storage/' . $logo_current) }}" class="h-12 w-auto rounded border border-zinc-200" />
                            @else
                                <div class="w-12 h-12 rounded bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center">
                                    <flux:icon.photo class="size-5 text-zinc-400" />
                                </div>
                            @endif
                            <input type="file" wire:model="logo_file" accept="image/*"
                                class="text-sm text-zinc-600 dark:text-zinc-400
                                       file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0
                                       file:text-sm file:font-medium file:bg-zinc-100 file:text-zinc-700
                                       hover:file:bg-zinc-200 dark:file:bg-zinc-800 dark:file:text-zinc-300" />
                        </div>
                        @error('logo_file') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </flux:card>
        </div>
    </flux:tab.panel>

    {{-- ── CONTACT & COMMERCE ───────────────────────────────────────────────── --}}
    <flux:tab.panel name="contact">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
            <flux:card class="space-y-4">
                <flux:heading size="sm" class="mb-4">Contact Details</flux:heading>
                <flux:input wire:model="contact_email" type="email" label="Contact Email" placeholder="info@example.com" />
                <flux:input wire:model="phone" label="Phone Number" placeholder="+1 (555) 000-0000" />
                <flux:input wire:model="whatsapp_number" label="WhatsApp Number" placeholder="+15550000000" />
                <flux:textarea wire:model="company_address" label="Company Address" rows="4" placeholder="Street, City, Country..." />
            </flux:card>

            <flux:card class="space-y-4">
                <flux:heading size="sm" class="mb-4">Commerce</flux:heading>
                <flux:textarea wire:model="shipping_text" label="Shipping Information" rows="4"
                    placeholder="We ship worldwide via insured courier..." />
                <flux:textarea wire:model="return_policy_text" label="Return Policy (short)" rows="4"
                    placeholder="Returns accepted within 7 days..." />
                <div>
                    <flux:textarea wire:model="whatsapp_template" label="WhatsApp Message Template" rows="4"
                        placeholder="Hello! I am interested in..." />
                    <p class="text-xs text-zinc-400 mt-1">Use <code class="bg-zinc-100 dark:bg-zinc-800 px-1 rounded">{gemstone_title}</code> and <code class="bg-zinc-100 dark:bg-zinc-800 px-1 rounded">{gemstone_sku}</code> as placeholders.</p>
                </div>
            </flux:card>
        </div>
    </flux:tab.panel>

    {{-- ── SEO ─────────────────────────────────────────────────────────────── --}}
    <flux:tab.panel name="seo">
        <div class="max-w-2xl space-y-6">
            <flux:card class="space-y-4">
                <flux:heading size="sm" class="mb-4">Default SEO</flux:heading>
                <flux:input wire:model="seo_default_title" label="Default Meta Title"
                    placeholder="Site Name — Tagline"
                    description="{{ strlen($seo_default_title) }}/60 characters" />
                <flux:textarea wire:model="seo_default_description" label="Default Meta Description" rows="3"
                    placeholder="A compelling description of the site..."
                    description="{{ strlen($seo_default_description) }}/160 characters" />
            </flux:card>
        </div>
    </flux:tab.panel>

    {{-- ── SOCIAL ───────────────────────────────────────────────────────────── --}}
    <flux:tab.panel name="social">
        <div class="max-w-2xl">
            <flux:card class="space-y-4">
                <flux:heading size="sm" class="mb-4">Social Media URLs</flux:heading>
                <flux:input wire:model="social_facebook" label="Facebook" type="url" placeholder="https://facebook.com/..." icon="globe-alt" />
                <flux:input wire:model="social_instagram" label="Instagram" type="url" placeholder="https://instagram.com/..." icon="globe-alt" />
                <flux:input wire:model="social_youtube" label="YouTube" type="url" placeholder="https://youtube.com/..." icon="globe-alt" />
                <flux:input wire:model="social_linkedin" label="LinkedIn" type="url" placeholder="https://linkedin.com/..." icon="globe-alt" />
                <flux:input wire:model="social_tiktok" label="TikTok" type="url" placeholder="https://tiktok.com/..." icon="globe-alt" />
                @error('social_facebook')  <flux:error>{{ $message }}</flux:error> @enderror
                @error('social_instagram') <flux:error>{{ $message }}</flux:error> @enderror
                @error('social_youtube')   <flux:error>{{ $message }}</flux:error> @enderror
                @error('social_linkedin')  <flux:error>{{ $message }}</flux:error> @enderror
            </flux:card>
        </div>
    </flux:tab.panel>

    {{-- ── TECHNICAL ────────────────────────────────────────────────────────── --}}
    <flux:tab.panel name="technical">
        <div class="max-w-2xl">
            <flux:card class="space-y-4">
                <flux:heading size="sm" class="mb-4">Analytics & Tracking</flux:heading>
                <flux:input wire:model="google_analytics_id" label="Google Analytics ID"
                    placeholder="G-XXXXXXXXXX or UA-XXXXXXXX-X"
                    description="Leave blank to disable Google Analytics tracking." />
                <flux:input wire:model="meta_pixel_id" label="Meta (Facebook) Pixel ID"
                    placeholder="000000000000000"
                    description="Leave blank to disable Meta Pixel tracking." />
                <div class="p-3 bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-900 rounded-lg text-sm text-amber-700 dark:text-amber-300">
                    ⚠️ These IDs are saved to settings but must be inserted into your layout templates to take effect.
                </div>
            </flux:card>
        </div>
    </flux:tab.panel>
</div>
