<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <flux:heading size="xl">Dashboard</flux:heading>
        <flux:subheading>Overview of your gemstone catalogue and recent activity.</flux:subheading>
    </x-slot:header>

    <!-- Top Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <flux:card>
            <div class="flex items-center gap-4">
                <div class="p-3 bg-gem-100 dark:bg-gem-900/30 text-gem-600 dark:text-gem-400 rounded-lg">
                    <flux:icon.sparkles class="size-6" />
                </div>
                <div>
                    <flux:subheading size="sm" class="uppercase tracking-wider">Gemstones</flux:subheading>
                    <flux:heading size="xl" class="mt-1">{{ number_format($stats['total_gemstones']) }}</flux:heading>
                    <div class="text-xs text-zinc-500 mt-1 flex gap-2">
                        <span>{{ $stats['published_gemstones'] }} Pub</span> •
                        <span>{{ $stats['draft_gemstones'] }} Dft</span>
                    </div>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-zinc-200 dark:border-zinc-800 text-xs text-zinc-600 flex justify-between">
                <span>Avail: {{ $stats['available_gemstones'] }}</span>
                <span>Rsvd: {{ $stats['reserved_gemstones'] }}</span>
                <span>Sold: {{ $stats['sold_gemstones'] }}</span>
            </div>
        </flux:card>

        <flux:card>
            <div class="flex items-center gap-4">
                <div class="p-3 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-lg">
                    <flux:icon.shopping-cart class="size-6" />
                </div>
                <div>
                    <flux:subheading size="sm" class="uppercase tracking-wider">Total Orders</flux:subheading>
                    <flux:heading size="xl" class="mt-1">{{ number_format($stats['total_orders']) }}</flux:heading>
                    <div class="text-xs text-amber-600 dark:text-amber-400 font-medium mt-1">
                        {{ $stats['pending_orders'] }} Pending Review
                    </div>
                </div>
            </div>
        </flux:card>

        <flux:card>
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg">
                    <flux:icon.users class="size-6" />
                </div>
                <div>
                    <flux:subheading size="sm" class="uppercase tracking-wider">Total Customers</flux:subheading>
                    <flux:heading size="xl" class="mt-1">{{ number_format($stats['total_customers']) }}</flux:heading>
                </div>
            </div>
        </flux:card>

        <flux:card>
            <div class="flex items-center gap-4">
                <div class="p-3 bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-lg">
                    <flux:icon.folder class="size-6" />
                </div>
                <div>
                    <flux:subheading size="sm" class="uppercase tracking-wider">Categories</flux:subheading>
                    <flux:heading size="xl" class="mt-1">{{ number_format($stats['total_categories']) }}</flux:heading>
                </div>
            </div>
        </flux:card>
    </div>

    <!-- Quick Links -->
    <div class="mb-8 flex flex-wrap gap-4">
        <flux:button variant="primary" icon="plus" href="{{ route('admin.gemstones.create') }}">Create Gemstone</flux:button>
        <flux:button variant="outline" icon="folder-open" href="{{ route('admin.categories.index') }}">Manage Categories</flux:button>
        <flux:button variant="outline" icon="shopping-bag" href="{{ route('admin.orders.index') }}">Manage Orders</flux:button>
        <flux:button variant="outline" icon="cog-8-tooth" href="{{ route('admin.settings.index') }}">Settings</flux:button>
    </div>

    <!-- Warnings Section (Only show if there are warnings) -->
    @if($missingImages > 0 || $missingSeo > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            @if($missingImages > 0)
                <flux:card class="border-orange-200 dark:border-orange-900/50 bg-orange-50/50 dark:bg-orange-900/10">
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-orange-100 dark:bg-orange-900/50 text-orange-600 dark:text-orange-400 rounded-lg mt-1">
                            <flux:icon.photo class="size-5" />
                        </div>
                        <div>
                            <flux:heading size="lg" class="text-orange-800 dark:text-orange-300">Missing Images</flux:heading>
                            <p class="text-sm text-orange-700 dark:text-orange-400 mt-1">
                                You have <strong>{{ $missingImages }}</strong> gemstones without any images.
                            </p>
                            <div class="mt-3">
                                <flux:button size="sm" variant="outline" href="{{ route('admin.gemstones.index') }}">Review Gemstones</flux:button>
                            </div>
                        </div>
                    </div>
                </flux:card>
            @endif

            @if($missingSeo > 0)
                <flux:card class="border-yellow-200 dark:border-yellow-900/50 bg-yellow-50/50 dark:bg-yellow-900/10">
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-yellow-100 dark:bg-yellow-900/50 text-yellow-600 dark:text-yellow-400 rounded-lg mt-1">
                            <flux:icon.magnifying-glass class="size-5" />
                        </div>
                        <div>
                            <flux:heading size="lg" class="text-yellow-800 dark:text-yellow-300">Missing SEO Meta Data</flux:heading>
                            <p class="text-sm text-yellow-700 dark:text-yellow-400 mt-1">
                                You have <strong>{{ $missingSeo }}</strong> gemstones missing meta title or description.
                            </p>
                            <div class="mt-3">
                                <flux:button size="sm" variant="outline" href="{{ route('admin.gemstones.index') }}">Review SEO Data</flux:button>
                            </div>
                        </div>
                    </div>
                </flux:card>
            @endif
        </div>
    @endif

    <!-- Main Content Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Recent Orders -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <flux:heading size="lg">Recent Orders</flux:heading>
                <flux:button size="sm" variant="subtle" href="{{ route('admin.orders.index') }}">View All</flux:button>
            </div>
            
            <flux:card class="!p-0 overflow-hidden">
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Order #</flux:table.column>
                        <flux:table.column>Customer</flux:table.column>
                        <flux:table.column>Total</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @forelse($recentOrders as $order)
                            <flux:table.row>
                                <flux:table.cell class="font-medium">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <div class="text-sm">{{ $order->customer_name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $order->customer_email }}</div>
                                </flux:table.cell>
                                <flux:table.cell>${{ number_format($order->total, 2) }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge size="sm" color="{{ $order->status_color }}" inset="top bottom">{{ $order->status_label }}</flux:badge>
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="4" class="text-center py-4 text-zinc-500">
                                    No recent orders found.
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </flux:card>
        </div>

        <!-- Recent Gemstones -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <flux:heading size="lg">Recently Added Gemstones</flux:heading>
                <flux:button size="sm" variant="subtle" href="{{ route('admin.gemstones.index') }}">View All</flux:button>
            </div>
            
            <flux:card class="!p-0 overflow-hidden">
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>SKU</flux:table.column>
                        <flux:table.column>Gemstone</flux:table.column>
                        <flux:table.column>Price</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @forelse($recentGemstones as $gem)
                            <flux:table.row>
                                <flux:table.cell class="font-medium text-xs text-zinc-500 whitespace-nowrap">{{ $gem->sku }}</flux:table.cell>
                                <flux:table.cell>
                                    <div class="text-sm font-medium line-clamp-1" title="{{ $gem->title }}">{{ $gem->title }}</div>
                                    <div class="text-xs text-zinc-500 mt-0.5">{{ $gem->carat_weight }} ct</div>
                                </flux:table.cell>
                                <flux:table.cell>
                                    @if($gem->price)
                                        ${{ number_format($gem->price, 2) }}
                                    @else
                                        <span class="text-zinc-400 text-sm italic">N/A</span>
                                    @endif
                                </flux:table.cell>
                                <flux:table.cell>
                                    @if($gem->status === 'published')
                                        <flux:badge size="sm" color="green" inset="top bottom">Published</flux:badge>
                                    @elseif($gem->status === 'draft')
                                        <flux:badge size="sm" color="gray" inset="top bottom">Draft</flux:badge>
                                    @else
                                        <flux:badge size="sm" color="zinc" inset="top bottom">{{ ucfirst($gem->status) }}</flux:badge>
                                    @endif
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="4" class="text-center py-4 text-zinc-500">
                                    No gemstones found.
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </flux:card>
        </div>

    </div>
</div>
