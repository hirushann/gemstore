<?php

namespace App\Livewire\Public;

use App\Models\Gemstone;
use App\Models\GemstoneCategory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.public')]
class Home extends Component
{
    public function render(): View
    {
        // Fetch featured or new arrivals (fallback to random if none featured)
        $featuredGemstones = Gemstone::with(['primaryImage', 'category'])
            ->published()
            ->featured()
            ->take(8)
            ->get();

        if ($featuredGemstones->isEmpty()) {
            $featuredGemstones = Gemstone::with(['primaryImage', 'category'])
                ->published()
                ->newArrivals()
                ->take(8)
                ->get();
        }

        if ($featuredGemstones->isEmpty()) {
            $featuredGemstones = Gemstone::with(['primaryImage', 'category'])
                ->published()
                ->inRandomOrder()
                ->take(8)
                ->get();
        }

        // Fetch top categories (Roots)
        $categories = GemstoneCategory::active()
            ->roots()
            ->ordered()
            ->take(6)
            ->get();

        return view('livewire.public.home', [
            'featuredGemstones' => $featuredGemstones,
            'categories' => $categories,
        ])->layoutData([
            'title' => 'Ceylon Natural Gems - Fine Gemstones & Investments',
            'metaDescription' => 'Discover the finest natural, unheated, and certified gemstones directly from Ceylon mines.',
        ]);
    }
}
