<?php

namespace App\Livewire\Admin;

use App\Models\Gemstone;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Dashboard extends Component
{
    public function render(): View
    {
        return view('livewire.admin.dashboard', [
            'stats' => $this->getStats(),
            'recentOrders' => $this->getRecentOrders(),
            'recentGemstones' => $this->getRecentGemstones(),
            'missingImages' => $this->getMissingImagesCount(),
            'missingSeo' => $this->getMissingSeoCount(),
        ]);
    }

    private function getStats(): array
    {
        return [
            'total_gemstones' => Gemstone::count(),
            'published_gemstones' => Gemstone::where('status', 'published')->count(),
            'draft_gemstones' => Gemstone::where('status', 'draft')->count(),
            'available_gemstones' => Gemstone::where('availability', 'available')->count(),
            'reserved_gemstones' => Gemstone::where('availability', 'reserved')->count(),
            'sold_gemstones' => Gemstone::where('availability', 'sold')->count(),
            'total_categories' => \App\Models\GemstoneCategory::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending_review')->count(),
            'total_customers' => Customer::count(),
            'revenue_ytd' => Order::where('status', '!=', 'cancelled')->sum('total'),
        ];
    }

    private function getRecentOrders()
    {
        return Order::with('customer')
            ->latest()
            ->take(5)
            ->get();
    }

    private function getRecentGemstones()
    {
        return Gemstone::latest()
            ->take(5)
            ->get();
    }

    private function getMissingImagesCount(): int
    {
        return Gemstone::whereDoesntHave('media')->count();
    }

    private function getMissingSeoCount(): int
    {
        return Gemstone::whereNull('meta_title')
            ->orWhereNull('meta_description')
            ->count();
    }
}
