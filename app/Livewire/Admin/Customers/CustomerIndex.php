<?php

namespace App\Livewire\Admin\Customers;

use App\Models\Customer;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class CustomerIndex extends Component
{
    use WithPagination;

    #[Url] public string $search       = '';
    #[Url] public string $filterActive = '';
    #[Url] public string $sortBy       = 'created_at';
    #[Url] public string $sortDir      = 'desc';

    public function updatedSearch(): void { $this->resetPage(); }

    public function render(): View
    {
        $customers = Customer::query()
            ->withCount('orders')
            ->withSum('orders', 'total')
            ->when($this->search, fn ($q) =>
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%')
            )
            ->when($this->filterActive !== '', fn ($q) => $q->where('is_active', $this->filterActive === '1'))
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(20);

        return view('livewire.admin.customers.customer-index', compact('customers'));
    }
}
