<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Admin' }} | {{ config('app.name', 'Gemstone Catalogue') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxStyles
</head>
<body class="min-h-screen bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 font-sans antialiased">

    <flux:sidebar sticky stashable class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-800">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        <flux:brand href="{{ route('admin.dashboard') }}" name="Gemstone Admin" class="px-2" />

        <flux:input as="button" variant="filled" placeholder="Search..." icon="magnifying-glass" class="mt-4" />

        <flux:navlist variant="outline" class="mt-4">
            <flux:navlist.item icon="home" href="{{ route('admin.dashboard') }}" :current="request()->routeIs('admin.dashboard')">Dashboard</flux:navlist.item>
            
            <flux:navlist.group expandable heading="Catalogue" class="mt-4">
                <flux:navlist.item icon="sparkles" href="{{ route('admin.gemstones.index') }}" :current="request()->routeIs('admin.gemstones.*')">Gemstones</flux:navlist.item>
                <flux:navlist.item icon="folder" href="{{ route('admin.categories.index') }}" :current="request()->routeIs('admin.categories.*')">Categories</flux:navlist.item>
                <flux:navlist.item icon="tag" href="{{ route('admin.attributes.index') }}" :current="request()->routeIs('admin.attributes.*')">Attributes</flux:navlist.item>
            </flux:navlist.group>

            <flux:navlist.group expandable heading="Commerce" class="mt-4">
                <flux:navlist.item icon="shopping-cart" href="{{ route('admin.orders.index') }}" :current="request()->routeIs('admin.orders.*')">Orders</flux:navlist.item>
                <flux:navlist.item icon="users" href="{{ route('admin.customers.index') }}" :current="request()->routeIs('admin.customers.*')">Customers</flux:navlist.item>
                <flux:navlist.item icon="currency-dollar" href="{{ route('admin.currencies.index') }}" :current="request()->routeIs('admin.currencies.*')">Currencies</flux:navlist.item>
            </flux:navlist.group>
            
            <flux:navlist.group expandable heading="System" class="mt-4">
                <flux:navlist.item icon="document-text" href="{{ route('admin.pages.index') }}" :current="request()->routeIs('admin.pages.*')">CMS Pages</flux:navlist.item>
                @can('manage-settings')
                    <flux:navlist.item icon="cog-8-tooth" href="{{ route('admin.settings.index') }}" :current="request()->routeIs('admin.settings.*')">Settings</flux:navlist.item>
                @endcan
            </flux:navlist.group>
        </flux:navlist>

        <flux:spacer />

        <flux:navlist variant="outline">
            <flux:navlist.item icon="user" href="{{ route('admin.profile') }}" :current="request()->routeIs('admin.profile')">Profile</flux:navlist.item>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <flux:navlist.item icon="arrow-right-start-on-rectangle" onclick="event.preventDefault(); this.closest('form').submit();">Logout</flux:navlist.item>
            </form>
        </flux:navlist>
    </flux:sidebar>

    <flux:header sticky class="lg:hidden border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-3" />
        <flux:brand href="{{ route('admin.dashboard') }}" name="Gemstone Admin" class="pl-2" />
    </flux:header>

    <flux:main class="flex flex-col gap-6 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
        @if (isset($breadcrumbs))
            <div class="mb-4">
                {{ $breadcrumbs }}
            </div>
        @endif

        @if (isset($header))
            <div class="flex items-center justify-between">
                <div>
                    {{ $header }}
                </div>
                @if (isset($actions))
                    <div class="flex items-center gap-3">
                        {{ $actions }}
                    </div>
                @endif
            </div>
        @endif

        {{ $slot }}
    </flux:main>

    <flux:toast />

    @fluxScripts
</body>
</html>
