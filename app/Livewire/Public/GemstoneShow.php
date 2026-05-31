<?php

namespace App\Livewire\Public;

use App\Models\Currency;
use App\Models\Gemstone;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Flux\Flux;

#[Layout('components.layouts.public')]
class GemstoneShow extends Component
{
    public Gemstone $gemstone;
    public Currency $currency;
    public string   $whatsappLink;
    public          $similarGemstones;

    public function mount(string $slug): void
    {
        $this->gemstone = Gemstone::published()
            ->with([
                'category', 'media', 'shape', 'origin', 'location', 'basicColor', 
                'tradeColor', 'treatment', 'certificate', 'clarity', 'cutGrade', 
                'selectionType', 'recommendations.primaryImage', 'recommendations.category', 'recommendations.basicColor'
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $this->currency = Currency::getDefault();
        $this->whatsappLink = $this->generateWhatsappLink();
        $this->loadSimilarGemstones();
    }

    private function generateWhatsappLink(): string
    {
        $settings = Setting::pluck('value', 'key');
        
        $rawNumber = $settings['whatsapp_number'] ?? '';
        $number = preg_replace('/[^0-9]/', '', $rawNumber);

        if (empty($number)) {
            return '#'; // Fallback if no number is configured
        }

        $template = $settings['whatsapp_template'] ?? "Hello, I am interested in gemstone {sku} - {title}. Please send me more details.";
        
        $priceFormatted = $this->currency->format($this->currency->convertFromUsd($this->gemstone->price));
        
        $message = str_replace(
            ['{sku}', '{title}', '{url}', '{price}', '{carat_weight}'],
            [
                $this->gemstone->sku,
                $this->gemstone->title,
                url()->current(),
                $priceFormatted,
                $this->gemstone->carat_weight . 'ct',
            ],
            $template
        );

        return "https://wa.me/{$number}?text=" . rawurlencode($message);
    }

    private function loadSimilarGemstones(): void
    {
        // First try to use explicit recommendations
        if ($this->gemstone->recommendations->count() > 0) {
            // Filter to only published recommendations
            $this->similarGemstones = $this->gemstone->recommendations
                ->where('status', 'published')
                ->take(4);
        } else {
            // Fall back to category-based similarities
            $this->similarGemstones = Gemstone::published()
                ->with(['primaryImage', 'category', 'basicColor'])
                ->where('category_id', $this->gemstone->category_id)
                ->where('id', '!=', $this->gemstone->id)
                ->orderByRaw("availability = 'available' DESC") // Available first
                ->latest()
                ->take(4)
                ->get();
        }
    }

    public function addToCart(CartService $cart)
    {
        try {
            $cart->add($this->gemstone);
            
            Flux::toast(
                variant: 'success',
                heading: 'Added to Cart',
                text: 'The gemstone has been added to your cart.',
            );

            $this->dispatch('cart-updated');
        } catch (\Exception $e) {
            Flux::toast(
                variant: 'danger',
                heading: 'Cannot add to cart',
                text: $e->getMessage(),
            );
        }
    }

    public function render(): View
    {
        $ogImage = $this->gemstone->og_image 
            ? asset('storage/' . $this->gemstone->og_image) 
            : ($this->gemstone->primaryImage ? asset('storage/' . $this->gemstone->primaryImage->file_path) : null);

        return view('livewire.public.gemstone-show')
            ->layoutData([
                'title'           => $this->gemstone->meta_title ?: $this->gemstone->title,
                'metaDescription' => $this->gemstone->meta_description ?: $this->gemstone->short_description,
                'canonical'       => $this->gemstone->canonical_url ?: route('gemstones.show', $this->gemstone->slug),
                'ogImage'         => $ogImage,
            ]);
    }
}
