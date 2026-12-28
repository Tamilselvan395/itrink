<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\Setting;
use App\Models\Video;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function index(Request $request): View
    {
        $banners = Banner::active()->orderBy('sort_order')->get();

        // Get signature featured product with its variants and gallery images
        $product = Product::active()
            ->with(['variants' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'), 'images'])
            ->where('is_featured', true)
            ->first();

        // Fallback to first active product if none marked as featured
        if (! $product) {
            $product = Product::active()
                ->with(['variants' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'), 'images'])
                ->first();
        }

        $videos = Video::active()->get();
        $recipes = Recipe::published()->with('category')->latest()->take(3)->get();

        $cartCount = $this->cartService->getItemCount();
        $cartTotals = $this->cartService->getTotals();

        return view('home', compact('banners', 'product', 'videos', 'recipes', 'cartCount', 'cartTotals'));
    }
}
