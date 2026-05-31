<?php

namespace App\Services;

use App\Models\Gemstone;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'cart.items';

    /**
     * Add a gemstone to the cart.
     */
    public function add(Gemstone $gemstone): void
    {
        // 1. Check availability
        if ($gemstone->availability !== 'available') {
            throw new \Exception("This gemstone is no longer available.");
        }

        $items = $this->getItemsRaw();

        // 2. Prevent duplicates (Quantity is always 1 for unique gemstones)
        if (in_array($gemstone->id, $items)) {
            throw new \Exception("This gemstone is already in your cart.");
        }

        $items[] = $gemstone->id;
        Session::put(self::SESSION_KEY, $items);
    }

    /**
     * Remove a gemstone from the cart.
     */
    public function remove(int $gemstoneId): void
    {
        $items = $this->getItemsRaw();
        $items = array_filter($items, fn($id) => $id !== $gemstoneId);
        
        Session::put(self::SESSION_KEY, array_values($items));
    }

    /**
     * Get all gemstones currently in the cart.
     */
    public function getItems()
    {
        $ids = $this->getItemsRaw();
        
        if (empty($ids)) {
            return collect();
        }

        // We fetch the latest data from DB to ensure prices/availability are accurate
        $gemstones = Gemstone::published()
            ->with(['primaryImage', 'category'])
            ->whereIn('id', $ids)
            ->get();

        // Check if any items became unavailable while in the cart
        $availableGemstones = $gemstones->filter(fn($gem) => $gem->availability === 'available');

        // Auto-remove unavailable items from session if there's a discrepancy
        if ($availableGemstones->count() !== count($ids)) {
            $availableIds = $availableGemstones->pluck('id')->toArray();
            Session::put(self::SESSION_KEY, $availableIds);
        }

        return $availableGemstones;
    }

    /**
     * Calculate subtotal in USD.
     */
    public function getSubtotalUsd(): float
    {
        return $this->getItems()->sum('price');
    }

    /**
     * Get total number of items in the cart.
     */
    public function count(): int
    {
        return count($this->getItemsRaw());
    }

    /**
     * Empty the cart completely.
     */
    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * Get the raw array of IDs from the session.
     */
    private function getItemsRaw(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }
}
