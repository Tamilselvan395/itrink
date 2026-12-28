<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function index(): View
    {
        $cartTotals = $this->cartService->getTotals();

        return view('cart.index', compact('cartTotals'));
    }

    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1|max:50',
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);
        $variantId = ! empty($validated['product_variant_id']) ? (int) $validated['product_variant_id'] : null;

        $this->cartService->addItem((int) $validated['product_id'], $variantId, $quantity);

        if ($request->wantsJson()) {
            $cartTotals = $this->cartService->getTotals();

            return response()->json([
                'success' => true,
                'message' => 'Added to your cart!',
                'itemCount' => $this->cartService->getItemCount(),
                'cart' => $cartTotals,
                'drawerHtml' => view('partials.cart-drawer-body', compact('cartTotals'))->render(),
            ]);
        }

        if ($request->input('action') === 'buy_now') {
            return redirect()->route('checkout.index');
        }

        return redirect()->back()->with('success', 'Added to cart!');
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'cart_item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:0|max:50',
        ]);

        $this->cartService->updateQuantity((int) $validated['cart_item_id'], (int) $validated['quantity']);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'cart' => $this->cartService->getTotals(),
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function setQuantity(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:0|max:50',
        ]);

        $variantId = ! empty($validated['product_variant_id']) ? (int) $validated['product_variant_id'] : null;
        $this->cartService->setItemQuantity((int) $validated['product_id'], $variantId, (int) $validated['quantity']);

        $cartTotals = $this->cartService->getTotals();

        return response()->json([
            'success' => true,
            'quantity' => (int) $validated['quantity'],
            'itemCount' => $this->cartService->getItemCount(),
            'cart' => $cartTotals,
            'drawerHtml' => view('partials.cart-drawer-body', compact('cartTotals'))->render(),
        ]);
    }

    public function remove(int $id, Request $request): JsonResponse|RedirectResponse
    {
        $this->cartService->removeItem($id);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'cart' => $this->cartService->getTotals(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed');
    }

    public function applyCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $subtotal = $this->cartService->getSubtotal();
        $discount = Discount::active()->where('code', trim($validated['code']))->first();

        if (! $discount || ! $discount->isValidForAmount($subtotal)) {
            $msg = 'Invalid or expired coupon code, or minimum order amount not met.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        session(['applied_coupon' => $discount->code]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon ' . $discount->code . ' applied successfully!',
                'cart' => $this->cartService->getTotals(),
            ]);
        }

        return redirect()->back()->with('success', 'Coupon applied!');
    }

    public function removeCoupon(Request $request): JsonResponse|RedirectResponse
    {
        session()->forget('applied_coupon');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon removed',
                'cart' => $this->cartService->getTotals(),
            ]);
        }

        return redirect()->back()->with('success', 'Coupon removed');
    }
}
