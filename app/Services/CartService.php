<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Discount;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function getSessionId(): string
    {
        if (! Session::has('cart_session_id')) {
            Session::put('cart_session_id', bin2hex(random_bytes(16)));
        }

        return Session::get('cart_session_id');
    }

    public function getItems(): Collection
    {
        $query = CartItem::with(['product.images', 'variant']);

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', $this->getSessionId());
        }

        return $query->get();
    }

    public function getItemCount(): int
    {
        $query = CartItem::query();

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', $this->getSessionId());
        }

        return (int) $query->sum('quantity');
    }

    public function addItem(int $productId, ?int $variantId = null, int $quantity = 1): CartItem
    {
        $product = Product::findOrFail($productId);
        $variant = $variantId ? ProductVariant::where('product_id', $product->id)->find($variantId) : null;

        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        $query = CartItem::where('product_id', $productId);
        if ($variantId) {
            $query->where('product_variant_id', $variantId);
        } else {
            $query->whereNull('product_variant_id');
        }

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }

        $cartItem = $query->first();

        if ($cartItem) {
            $cartItem->quantity += max(1, $quantity);
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'product_id' => $productId,
                'product_variant_id' => $variantId,
                'quantity' => max(1, $quantity),
            ]);
        }

        return $cartItem;
    }

    public function updateQuantity(int $cartItemId, int $quantity): ?CartItem
    {
        $query = CartItem::where('id', $cartItemId);

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', $this->getSessionId());
        }

        $cartItem = $query->first();

        if (! $cartItem) {
            return null;
        }

        if ($quantity <= 0) {
            $cartItem->delete();
            return null;
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return $cartItem;
    }

    public function setItemQuantity(int $productId, ?int $variantId, int $quantity): ?CartItem
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        $query = CartItem::where('product_id', $productId);
        if ($variantId) {
            $query->where('product_variant_id', $variantId);
        } else {
            $query->whereNull('product_variant_id');
        }

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }

        $cartItem = $query->first();

        if ($quantity <= 0) {
            if ($cartItem) {
                $cartItem->delete();
            }

            return null;
        }

        if ($cartItem) {
            $cartItem->quantity = min(50, $quantity);
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'product_id' => $productId,
                'product_variant_id' => $variantId,
                'quantity' => min(50, max(1, $quantity)),
            ]);
        }

        return $cartItem;
    }

    public function removeItem(int $cartItemId): bool
    {
        $query = CartItem::where('id', $cartItemId);

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', $this->getSessionId());
        }

        return (bool) $query->delete();
    }

    public function getSubtotal(): float
    {
        return $this->getItems()->sum(function ($item) {
            return $item->subtotal;
        });
    }

    public function getShippingFee(float $subtotal): float
    {
        $threshold = (float) Setting::get('free_shipping_threshold', 499.00);
        $fee = (float) Setting::get('standard_shipping_fee', 50.00);

        if ($subtotal >= $threshold || $subtotal == 0) {
            return 0.00;
        }

        return $fee;
    }

    public function getDiscountAmount(float $subtotal): float
    {
        $couponCode = Session::get('applied_coupon');
        if (! $couponCode) {
            return 0.00;
        }

        $discount = Discount::active()->where('code', $couponCode)->first();
        if (! $discount || ! $discount->isValidForAmount($subtotal)) {
            Session::forget('applied_coupon');
            return 0.00;
        }

        return $discount->calculateDiscount($subtotal);
    }

    public function getTotals(): array
    {
        $items = $this->getItems();
        $subtotal = $items->sum(fn ($i) => $i->subtotal);
        $discount = $this->getDiscountAmount($subtotal);
        $taxable = max(0, $subtotal - $discount);
        $shipping = $this->getShippingFee($taxable);
        $total = $taxable + $shipping;

        return [
            'items' => $items,
            'count' => $items->sum('quantity'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'coupon_code' => Session::get('applied_coupon'),
            'shipping' => $shipping,
            'free_shipping_threshold' => (float) Setting::get('free_shipping_threshold', 499.00),
            'free_shipping_remaining' => max(0, (float) Setting::get('free_shipping_threshold', 499.00) - $taxable),
            'total' => $total,
        ];
    }

    public function mergeGuestCart(): void
    {
        if (! Auth::check()) {
            return;
        }

        $sessionId = Session::get('cart_session_id');
        if (! $sessionId) {
            return;
        }

        $guestItems = CartItem::where('session_id', $sessionId)->get();
        $userId = Auth::id();

        foreach ($guestItems as $guestItem) {
            $userItem = CartItem::where('user_id', $userId)
                ->where('product_id', $guestItem->product_id)
                ->where('product_variant_id', $guestItem->product_variant_id)
                ->first();

            if ($userItem) {
                $userItem->quantity += $guestItem->quantity;
                $userItem->save();
                $guestItem->delete();
            } else {
                $guestItem->user_id = $userId;
                $guestItem->session_id = null;
                $guestItem->save();
            }
        }

        Session::forget('cart_session_id');
    }
}
