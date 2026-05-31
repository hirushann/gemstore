<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Homepage (redirects to catalogue for now)
Route::get('/', function () {
    return redirect()->route('gemstones.index');
});

// Public Gemstone Catalogue
Route::get('gemstones', \App\Livewire\Public\Catalogue\GemstoneCatalogue::class)->name('gemstones.index');
Route::get('gemstones/{slug}', \App\Livewire\Public\GemstoneShow::class)->name('gemstones.show');

// Cart & Checkout
Route::get('cart', \App\Livewire\Public\Cart\CartIndex::class)->name('cart.index');
Route::get('checkout', \App\Livewire\Public\Cart\Checkout::class)->name('checkout');
Route::get('checkout/success/{order}', \App\Livewire\Public\Cart\CheckoutSuccess::class)->name('checkout.success');

// ── Auth Routes (Placeholders until Phase 3 auth components are built) ────────
Route::middleware('guest')->group(function () {
    Route::get('login', \App\Livewire\Auth\Login::class)->name('login');
    Route::get('register', function() { return 'Register Page Placeholder'; })->name('register');
    Route::get('forgot-password', function() { return 'Forgot Password Placeholder'; })->name('password.request');
    Route::get('reset-password/{token}', function() { return 'Reset Password Placeholder'; })->name('password.reset');
});

Route::post('logout', function() { auth()->logout(); return redirect('/'); })->name('logout')->middleware('auth');

// ── Admin Routes ──────────────────────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/', \App\Livewire\Admin\Dashboard::class)->name('dashboard');

        // Profile
        Route::get('profile', \App\Livewire\Admin\Profile\ProfileForm::class)->name('profile');

        // ── Placeholders for unimplemented features ───────────────────────────
        
        // Gemstones
        Route::get('gemstones', \App\Livewire\Admin\Gemstones\GemstoneIndex::class)->name('gemstones.index');
        Route::get('gemstones/create', \App\Livewire\Admin\Gemstones\GemstoneForm::class)->name('gemstones.create');
        Route::get('gemstones/{gemstone}/edit', \App\Livewire\Admin\Gemstones\GemstoneForm::class)->name('gemstones.edit');

        // Categories
        Route::get('categories', \App\Livewire\Admin\Categories\CategoryIndex::class)->name('categories.index');
        Route::get('categories/create', \App\Livewire\Admin\Categories\CategoryForm::class)->name('categories.create');
        Route::get('categories/{category}/edit', \App\Livewire\Admin\Categories\CategoryForm::class)->name('categories.edit');

        // Attributes
        Route::get('attributes', \App\Livewire\Admin\Attributes\AttributeManager::class)->name('attributes.index');
        Route::get('attributes/{group}/create', \App\Livewire\Admin\Attributes\AttributeForm::class)->name('attributes.create');
        Route::get('attributes/{group}/{id}/edit', \App\Livewire\Admin\Attributes\AttributeForm::class)->name('attributes.edit');

        // Orders
        Route::get('orders', \App\Livewire\Admin\Orders\OrderIndex::class)->name('orders.index');
        Route::get('orders/{order}', \App\Livewire\Admin\Orders\OrderShow::class)->name('orders.show');

        // Customers
        Route::get('customers', \App\Livewire\Admin\Customers\CustomerIndex::class)->name('customers.index');
        Route::get('customers/{customer}', \App\Livewire\Admin\Customers\CustomerShow::class)->name('customers.show');

        // CMS Pages
        Route::get('pages', \App\Livewire\Admin\Pages\PageIndex::class)->name('pages.index');

        // Currencies
        Route::get('currencies', \App\Livewire\Admin\Currencies\CurrencyManager::class)->name('currencies.index');

        // Settings
        Route::get('settings', \App\Livewire\Admin\Settings\SettingsPage::class)->name('settings.index');
    });
