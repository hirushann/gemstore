<?php

namespace App\Livewire\Admin\Orders;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class OrderShow extends Component
{
    public Order $order;

    public string $status         = '';
    public string $payment_status = '';
    public string $tracking_number = '';
    public string $admin_notes    = '';

    public function mount(Order $order): void
    {
        $this->order          = $order->load(['items.gemstone', 'customer']);
        $this->status         = $order->status;
        $this->payment_status = $order->payment_status;
        $this->tracking_number = $order->tracking_number ?? '';
        $this->admin_notes    = $order->admin_notes ?? '';
    }

    public function save(): void
    {
        $this->validate([
            'status'         => 'required|in:pending_review,confirmed,awaiting_payment,paid,processing,shipped,completed,cancelled,refunded',
            'payment_status' => 'required|in:unpaid,partially_paid,paid,refunded',
            'tracking_number'=> 'nullable|string|max:255',
            'admin_notes'    => 'nullable|string',
        ]);

        $this->order->update([
            'status'          => $this->status,
            'payment_status'  => $this->payment_status,
            'tracking_number' => $this->tracking_number ?: null,
            'admin_notes'     => $this->admin_notes ?: null,
        ]);

        $this->order->refresh();
        $this->js("Flux.toast('Order updated successfully.')");
    }

    public function cancelOrder(bool $restock = false): void
    {
        $this->order->update([
            'status' => 'cancelled'
        ]);

        if ($restock) {
            foreach ($this->order->items as $item) {
                if ($item->gemstone) {
                    $item->gemstone->update(['availability' => 'available']);
                }
            }
            $this->js("Flux.toast('Order cancelled and gemstones restocked.')");
        } else {
            $this->js("Flux.toast('Order cancelled (gemstones remain reserved/sold).')");
        }

        $this->status = 'cancelled';
        $this->order->refresh();
    }

    public function render(): View
    {
        return view('livewire.admin.orders.order-show');
    }
}
