<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $settings = \App\Models\Setting::pluck('value', 'key');
        $siteName = $settings['site_name'] ?? config('app.name');
    @endphp

    <title>{{ $title ?? $settings['seo_default_title'] ?? config('app.name', 'Gemstone Catalogue') }}</title>

    <!-- Meta Tags -->
    <meta name="description" content="{{ $metaDescription ?? $settings['seo_default_description'] ?? 'Fine natural gemstones and investment pieces.' }}">
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="{{ $ogTitle ?? $title ?? $settings['seo_default_title'] ?? config('app.name') }}">
    <meta property="og:description" content="{{ $ogDescription ?? $metaDescription ?? $settings['seo_default_description'] ?? 'Fine natural gemstones and investment pieces.' }}">
    @if(isset($ogImage))
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:type" content="website">

    @if(isset($canonical))
        <link rel="canonical" href="{{ $canonical }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxStyles

    <!-- Technical IDs -->
    @if(!empty($settings['google_analytics_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['google_analytics_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $settings['google_analytics_id'] }}');
        </script>
    @endif
</head>
<body class="min-h-full bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 font-sans antialiased flex flex-col">

    {{-- Top Promo Banner (Optional) --}}
    @if(!empty($settings['shipping_text']))
        <div class="bg-gem-900 text-gem-50 py-1.5 px-4 text-center text-xs font-medium tracking-wide">
            {{ Str::limit($settings['shipping_text'], 80) }}
        </div>
    @endif

    {{-- Main Navbar --}}
    <flux:header sticky class="bg-white/80 dark:bg-zinc-950/80 backdrop-blur-md border-b border-zinc-200 dark:border-zinc-800 z-40">
        
        {{-- Desktop Nav --}}
        <flux:navbar class="container mx-auto px-4 max-w-7xl">
            @if(isset($settings['logo']) && $settings['logo'])
                <a href="{{ route('gemstones.index') }}" class="flex items-center gap-2">
                    <img src="{{ asset('storage/' . $settings['logo']) }}" alt="{{ $siteName }}" class="h-8 w-auto">
                </a>
            @else
                <flux:brand href="{{ route('gemstones.index') }}" name="{{ $siteName }}" class="text-xl" />
            @endif

            <flux:navbar.item href="{{ route('gemstones.index') }}" class="ml-8" :current="request()->routeIs('gemstones.*')">Gemstones</flux:navbar.item>
            
            <flux:spacer />

            <div class="hidden sm:flex items-center gap-4">
                @if(isset($settings['phone']))
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}" class="text-sm font-medium hover:text-gem-600 transition-colors">
                        {{ $settings['phone'] }}
                    </a>
                @endif
                <flux:button variant="ghost" size="sm" icon="magnifying-glass" />
                
                {{-- Cart --}}
                <div class="relative">
                    <flux:button variant="ghost" size="sm" icon="shopping-cart" href="{{ route('cart.index') }}" />
                    @php $cartCount = app(\App\Services\CartService::class)->count(); @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-gem-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full min-w-[1.25rem] text-center border-2 border-white dark:border-zinc-950">
                            {{ $cartCount }}
                        </span>
                    @endif
                </div>

                @auth
                    <flux:dropdown align="end">
                        <flux:button variant="ghost" size="sm" icon="user" />
                        <flux:menu>
                            @if(auth()->user()->role === 'admin')
                                <flux:menu.item href="{{ route('admin.dashboard') }}" icon="cog-8-tooth">Admin Panel</flux:menu.item>
                                <flux:menu.separator />
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <flux:menu.item icon="arrow-right-start-on-rectangle" onclick="event.preventDefault(); this.closest('form').submit();">Logout</flux:menu.item>
                            </form>
                        </flux:menu>
                    </flux:dropdown>
                @else
                    <flux:button variant="primary" size="sm" href="{{ route('login') }}">Login</flux:button>
                @endauth
            </div>
            
            {{-- Mobile Toggle --}}
            <flux:sidebar.toggle class="sm:hidden" icon="bars-3" />
        </flux:navbar>
    </flux:header>

    {{-- Mobile Sidebar (Hidden on desktop) --}}
    <flux:sidebar stashable sticky class="sm:hidden bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-800">
        <flux:sidebar.toggle icon="x-mark" />
        <flux:brand href="{{ route('gemstones.index') }}" name="{{ $siteName }}" class="px-2" />
        <flux:navlist variant="outline" class="mt-4">
            <flux:navlist.item icon="sparkles" href="{{ route('gemstones.index') }}" :current="request()->routeIs('gemstones.*')">Gemstones</flux:navlist.item>
            @auth
                @if(auth()->user()->role === 'admin')
                    <flux:navlist.item icon="cog-8-tooth" href="{{ route('admin.dashboard') }}">Admin Panel</flux:navlist.item>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:navlist.item icon="arrow-right-start-on-rectangle" onclick="event.preventDefault(); this.closest('form').submit();">Logout</flux:navlist.item>
                </form>
            @else
                <flux:navlist.item icon="user" href="{{ route('login') }}">Login</flux:navlist.item>
            @endauth
        </flux:navlist>
    </flux:sidebar>

    {{-- Main Content --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-zinc-50 dark:bg-zinc-900 border-t border-zinc-200 dark:border-zinc-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    @if(isset($settings['logo']) && $settings['logo'])
                        <img src="{{ asset('storage/' . $settings['logo']) }}" alt="{{ $siteName }}" class="h-8 w-auto mb-4 opacity-50 grayscale">
                    @else
                        <span class="text-xl font-bold text-zinc-400 mb-4 block">{{ $siteName }}</span>
                    @endif
                    <p class="text-sm text-zinc-500 max-w-sm">{{ $settings['seo_default_description'] ?? 'Fine natural gemstones and investment pieces.' }}</p>
                </div>
                
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 uppercase tracking-wider mb-4">Contact</h3>
                    <ul class="space-y-3 text-sm text-zinc-500">
                        @if(isset($settings['contact_email']))
                            <li><a href="mailto:{{ $settings['contact_email'] }}" class="hover:text-gem-600 transition-colors">{{ $settings['contact_email'] }}</a></li>
                        @endif
                        @if(isset($settings['phone']))
                            <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}" class="hover:text-gem-600 transition-colors">{{ $settings['phone'] }}</a></li>
                        @endif
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 uppercase tracking-wider mb-4">Follow Us</h3>
                    <div class="flex gap-4">
                        @foreach(['facebook', 'instagram', 'youtube', 'linkedin'] as $social)
                            @if(isset($settings["social_{$social}"]) && $settings["social_{$social}"])
                                <a href="{{ $settings["social_{$social}"] }}" target="_blank" class="text-zinc-400 hover:text-gem-600 transition-colors">
                                    <span class="sr-only">{{ ucfirst($social) }}</span>
                                    <flux:icon.globe-alt class="size-5" />
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-zinc-200 dark:border-zinc-800 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-zinc-500">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
                <div class="flex gap-4">
                    <a href="#" class="hover:text-zinc-900 dark:hover:text-zinc-300">Privacy Policy</a>
                    <a href="#" class="hover:text-zinc-900 dark:hover:text-zinc-300">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <flux:toast />
    @fluxScripts
</body>
</html>
