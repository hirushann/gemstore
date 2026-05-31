<?php

namespace App\Livewire\Public\Cart;

use App\Models\Currency;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('components.layouts.public')]
class CartIndex extends Component
{
    public Currency $currency;

    public function mount(): void
    {
        $this->currency = Currency::getDefault();
    }

    public function removeItem(int $gemstoneId, CartService $cart): void
    {
        $cart->remove($gemstoneId);
        $this->dispatch('cart-updated');
    }

    #[On('cart-updated')]
    public function render(CartService $cart): View
    {
        $items = $cart->getItems();
        $subtotalUsd = $cart->getSubtotalUsd();
        $subtotalConverted = $this->currency->convertFromUsd($subtotalUsd);

        return view('livewire.public.cart.cart-index', [
            'items' => $items,
            'subtotal' => $subtotalConverted,
        ])->layoutData([
            'title' => 'Shopping Cart',
        ]);
    }
}
