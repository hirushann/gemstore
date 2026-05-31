<?php

namespace App\Livewire\Public\Cart;

use App\Models\Currency;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.public')]
class Checkout extends Component
{
    #[Validate('required|string|max:255')]
    public string $customer_name = '';

    #[Validate('required|email|max:255')]
    public string $customer_email = '';

    #[Validate('required|string|max:50')]
    public string $customer_phone = '';

    #[Validate('required|string|max:1000')]
    public string $shipping_address = '';

    #[Validate('nullable|string|max:1000')]
    public ?string $customer_notes = null;

    public Currency $currency;
    public $items;
    public float $subtotal;

    public function mount(CartService $cart): void
    {
        if ($cart->count() === 0) {
            $this->redirect(route('cart.index'));
            return;
        }

        $this->currency = Currency::getDefault();
        $this->items = $cart->getItems();
        $this->subtotal = $cart->getSubtotalUsd();

        if (auth()->check()) {
            $user = auth()->user();
            $this->customer_name = $user->name;
            $this->customer_email = $user->email;
        }
    }

    public function submitOrder(CartService $cart)
    {
        $this->validate();

        // Refresh items to ensure they are still available
        $items = $cart->getItems();
        if ($items->isEmpty()) {
            session()->flash('error', 'Your cart is empty or items became unavailable.');
            return redirect()->route('cart.index');
        }

        $subtotalUsd = $cart->getSubtotalUsd();

        DB::beginTransaction();
        try {
            // Generate a unique order number (e.g., ORD-2026-ABC12)
            $orderNumber = 'ORD-' . date('Y') . '-' . strtoupper(Str::random(5));

            $order = Order::create([
                'customer_id'      => auth()->id(), // Null for guests
                'order_number'     => $orderNumber,
                'status'           => 'pending_review',
                'payment_status'   => 'unpaid',
                'currency_code'    => $this->currency->code,
                'subtotal'         => $subtotalUsd,
                'discount_amount'  => 0,
                'total'            => $subtotalUsd,
                'customer_name'    => $this->customer_name,
                'customer_email'   => $this->customer_email,
                'customer_phone'   => $this->customer_phone,
                'shipping_address' => $this->shipping_address,
                'customer_notes'   => $this->customer_notes,
            ]);

            foreach ($items as $gemstone) {
                // Double check availability at the absolute last second
                if ($gemstone->availability !== 'available') {
                    throw new \Exception("Gemstone {$gemstone->sku} is no longer available.");
                }

                OrderItem::create([
                    'order_id'       => $order->id,
                    'gemstone_id'    => $gemstone->id,
                    'gemstone_title' => $gemstone->title,
                    'gemstone_sku'   => $gemstone->sku,
                    'price_snapshot' => $gemstone->price, // Stored in base currency (USD)
                    'carat_weight'   => $gemstone->carat_weight,
                    'quantity'       => 1,
                ]);

                // Reserve the gemstone so others cannot buy it
                $gemstone->update(['availability' => 'reserved']);
            }

            DB::commit();
            $cart->clear();

            return redirect()->route('checkout.success', ['order' => $order->order_number]);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Order could not be processed: ' . $e->getMessage());
            return redirect()->route('cart.index');
        }
    }

    public function render(): View
    {
        return view('livewire.public.cart.checkout')
            ->layoutData(['title' => 'Checkout']);
    }
}
