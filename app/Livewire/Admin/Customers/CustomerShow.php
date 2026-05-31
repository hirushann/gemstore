<?php

namespace App\Livewire\Admin\Customers;

use App\Models\Customer;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class CustomerShow extends Component
{
    public Customer $customer;

    public function mount(Customer $customer): void
    {
        $this->customer = $customer->load('orders');
    }

    public function toggleActive(): void
    {
        $this->customer->update(['is_active' => ! $this->customer->is_active]);
        $this->customer->refresh();
        $state = $this->customer->is_active ? 'enabled' : 'disabled';
        $this->js("Flux.toast('Account {$state}.')");
    }

    public function render(): View
    {
        return view('livewire.admin.customers.customer-show');
    }
}
