<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about');
    }

    public function showPolicy(string $slug): View
    {
        $policy = Policy::active()->where('slug', $slug)->firstOrFail();

        return view('pages.policy', [
            'policy' => $policy,
            'title' => $policy->title,
            'badge' => $policy->badge ?: 'Legal Documentation',
            'updated_at' => $policy->updated_at?->format('F j, Y') ?? now()->format('F j, Y'),
        ]);
    }

    public function privacy(): View
    {
        return $this->showPolicy('privacy-policy');
    }

    public function terms(): View
    {
        return $this->showPolicy('terms-and-conditions');
    }

    public function shipping(): View
    {
        return $this->showPolicy('shipping-policy');
    }

    public function returns(): View
    {
        return $this->showPolicy('returns-refund-policy');
    }

    public function faqs(): View
    {
        return view('pages.faqs');
    }
}
