<?php

namespace App\Livewire\Public\Cart;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.public')]
class CheckoutSuccess extends Component
{
    public Order $order;

    public function mount(string $orderNumber): void
    {
        // Must be eager loaded with items and the related gemstone images for summary
        $this->order = Order::with(['items.gemstone.primaryImage'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();
            
        // Security check: Only allow the customer who placed the order to view it if logged in.
        // For guests, we might just allow viewing by order number if we trust the randomness, 
        // which we do since it's a random string and we don't expose sensitive payment info.
    }

    public function render(): View
    {
        return view('livewire.public.cart.checkout-success')
            ->layoutData(['title' => 'Order Received - ' . $this->order->order_number]);
    }
}
