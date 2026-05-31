<?php

namespace App\Livewire\Admin\Orders;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class OrderIndex extends Component
{
    use WithPagination;

    #[Url] public string $search       = '';
    #[Url] public string $status       = '';
    #[Url] public string $paymentStatus = '';
    #[Url] public string $dateFrom     = '';
    #[Url] public string $dateTo       = '';
    #[Url] public string $sortBy       = 'created_at';
    #[Url] public string $sortDir      = 'desc';

    public function updatedSearch(): void      { $this->resetPage(); }
    public function updatedStatus(): void      { $this->resetPage(); }
    public function updatedPaymentStatus(): void { $this->resetPage(); }

    public function sort(string $field): void
    {
        $this->sortBy  = $field;
        $this->sortDir = ($this->sortBy === $field && $this->sortDir === 'desc') ? 'asc' : 'desc';
    }

    public function render(): View
    {
        $orders = Order::query()
            ->with('customer')
            ->when($this->search, function ($q) {
                $q->where(fn ($q2) =>
                    $q2->where('order_number', 'like', '%' . $this->search . '%')
                       ->orWhere('customer_name', 'like', '%' . $this->search . '%')
                       ->orWhere('customer_email', 'like', '%' . $this->search . '%')
                       ->orWhere('customer_phone', 'like', '%' . $this->search . '%')
                );
            })
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->paymentStatus, fn ($q) => $q->where('payment_status', $this->paymentStatus))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(20);

        return view('livewire.admin.orders.order-index', compact('orders'));
    }
}
