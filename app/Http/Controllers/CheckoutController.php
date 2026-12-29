<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Services\OrderAttributionService;
use App\Services\OrderNotificationService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected RazorpayService $razorpayService,
        protected OrderAttributionService $attributionService,
        protected OrderNotificationService $notificationService
    ) {}

    public function index(): View|RedirectResponse
    {
        $totals = $this->cartService->getTotals();

        if ($totals['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('info', 'Your cart is empty. Please add items before checking out.');
        }

        $user = Auth::user();
        $savedAddresses = $user ? $user->customerAddresses()->get() : collect();
        $defaultAddress = $savedAddresses->firstWhere('is_default', true) ?? $savedAddresses->first();

        return view('checkout.index', [
            'totals'          => $totals,
            'user'            => $user,
            'savedAddresses'  => $savedAddresses,
            'defaultAddress'  => $defaultAddress,
            'razorpayEnabled' => $this->razorpayService->isConfigured(),
        ]);
    }

    public function process(Request $request): JsonResponse|RedirectResponse
    {
        $totals = $this->cartService->getTotals();

        if ($totals['items']->isEmpty()) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Your cart is empty.'], 422);
            }

            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name'   => ['required', 'string', 'max:255'],
            'customer_email'  => ['required', 'email', 'max:255'],
            'customer_phone'  => ['required', 'string', 'max:30'],
            'street_address'  => ['required', 'string', 'max:255'],
            'apartment_suite' => ['nullable', 'string', 'max:255'],
            'city'            => ['required', 'string', 'max:100'],
            'state'           => ['required', 'string', 'max:100'],
            'postal_code'     => ['required', 'string', 'max:20'],
            'payment_method'  => ['required', 'string', 'in:cod,razorpay'],
            'customer_notes'  => ['nullable', 'string', 'max:1000'],
            'save_address'    => ['nullable', 'boolean'],
        ]);

        if ($validated['payment_method'] === 'razorpay') {
            if (! $this->razorpayService->isConfigured()) {
                $message = 'Razorpay keys are not configured yet. Please add RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET in .env or choose Cash on Delivery.';
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $message], 422);
                }

                return back()->withInput()->with('error', $message);
            }

            try {
                $orderNumber = Order::generateOrderNumber();
                $razorpayOrder = $this->razorpayService->createOrder(
                    (float) $totals['total'],
                    $orderNumber,
                    [
                        'customer_name'  => $validated['customer_name'],
                        'customer_email' => $validated['customer_email'],
                    ]
                );

                $order = DB::transaction(function () use ($validated, $totals, $orderNumber, $razorpayOrder): Order {
                    return $this->createOrderRecord(
                        $validated,
                        $totals,
                        $orderNumber,
                        'razorpay',
                        $razorpayOrder['id'],
                        finalizeInventoryAndCart: false
                    );
                });

                return response()->json([
                    'success'           => true,
                    'key_id'            => $this->razorpayService->getKeyId(),
                    'razorpay_order_id' => $razorpayOrder['id'],
                    'amount'            => $razorpayOrder['amount'],
                    'currency'          => $razorpayOrder['currency'] ?? 'INR',
                    'order_number'      => $order->order_number,
                    'prefill'           => [
                        'name'    => $order->customer_name,
                        'email'   => $order->customer_email,
                        'contact' => $order->customer_phone,
                    ],
                ]);
            } catch (\Throwable $e) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
                }

                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        try {
            $order = DB::transaction(function () use ($validated, $totals): Order {
                $orderNumber = Order::generateOrderNumber();

                return $this->createOrderRecord(
                    $validated,
                    $totals,
                    $orderNumber,
                    'cod',
                    null,
                    finalizeInventoryAndCart: true
                );
            });

            $this->notificationService->sendOrderPlacedNotifications($order);

            return redirect()->route('checkout.success', $order->order_number);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'An error occurred while placing your order. Please try again: ' . $e->getMessage());
        }
    }

    public function verifyRazorpay(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_number'        => ['required', 'string'],
            'razorpay_order_id'   => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature'  => ['required', 'string'],
        ]);

        $order = Order::with(['items.product', 'items.variant'])
            ->where('order_number', $validated['order_number'])
            ->where('payment_method', 'razorpay')
            ->where('payment_transaction_id', $validated['razorpay_order_id'])
            ->firstOrFail();

        if (! $this->razorpayService->verifySignature(
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature']
        )) {
            $order->update(['payment_status' => 'failed']);

            return response()->json([
                'success' => false,
                'message' => 'Payment signature verification failed. Please contact support if money was debited.',
            ], 422);
        }

        $wasNewlyPaid = false;

        DB::transaction(function () use ($order, $validated, &$wasNewlyPaid): void {
            if ($order->payment_status !== 'paid') {
                $wasNewlyPaid = true;

                OrderNotificationService::withoutStatusNotifications(function () use ($order, $validated): void {
                    $order->update([
                        'payment_status'         => 'paid',
                        'status'                 => 'confirmed',
                        'payment_transaction_id' => $validated['razorpay_payment_id'],
                    ]);
                });

                foreach ($order->items as $item) {
                    if ($item->variant && $item->variant->stock_quantity >= $item->quantity) {
                        $item->variant->decrement('stock_quantity', $item->quantity);
                    }
                    if ($item->product && $item->product->track_stock && $item->product->stock_quantity >= $item->quantity) {
                        $item->product->decrement('stock_quantity', $item->quantity);
                    }
                }
            }

            $this->clearActiveCart();
        });

        if ($wasNewlyPaid) {
            $this->notificationService->sendOrderPlacedNotifications($order);
        }

        return response()->json([
            'success'      => true,
            'redirect_url' => route('checkout.success', $order->order_number),
        ]);
    }

    public function success(string $orderNumber): View
    {
        $order = Order::with(['items', 'address'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('checkout.success', [
            'order' => $order,
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<string, mixed>  $totals
     */
    protected function createOrderRecord(
        array $validated,
        array $totals,
        string $orderNumber,
        string $paymentMethod,
        ?string $transactionId,
        bool $finalizeInventoryAndCart
    ): Order {
        $attribution = $this->attributionService->getAttribution();

        $order = Order::create([
            'order_number'           => $orderNumber,
            'user_id'                => Auth::id(),
            'customer_name'          => $validated['customer_name'],
            'customer_email'         => $validated['customer_email'],
            'customer_phone'         => $validated['customer_phone'],
            'subtotal'               => $totals['subtotal'],
            'discount_amount'        => $totals['discount'],
            'discount_code'          => $totals['coupon_code'],
            'shipping_fee'           => $totals['shipping'],
            'tax_amount'             => 0.00,
            'total_amount'           => $totals['total'],
            'currency'               => 'INR',
            'status'                 => 'pending',
            'payment_method'         => $paymentMethod,
            'payment_status'         => 'pending',
            'payment_transaction_id' => $transactionId,
            'customer_notes'         => $validated['customer_notes'] ?? null,
            'traffic_source'         => $attribution['traffic_source'],
            'session_count'          => $attribution['session_count'],
            'first_visit_at'         => $attribution['first_visit_at'],
            'utm_source'             => $attribution['utm_source'],
            'utm_medium'             => $attribution['utm_medium'],
            'utm_campaign'           => $attribution['utm_campaign'],
            'referrer_url'           => $attribution['referrer_url'],
            'landing_page'           => $attribution['landing_page'],
            'placed_at'              => now(),
        ]);

        foreach ($totals['items'] as $cartItem) {
            $unitPrice = $cartItem->variant ? (float) $cartItem->variant->price : (float) $cartItem->product->price;
            $itemSubtotal = $unitPrice * $cartItem->quantity;

            OrderItem::create([
                'order_id'           => $order->id,
                'product_id'         => $cartItem->product_id,
                'product_variant_id' => $cartItem->product_variant_id,
                'product_name'       => $cartItem->product->name,
                'variant_name'       => $cartItem->variant ? $cartItem->variant->name : null,
                'unit_price'         => $unitPrice,
                'quantity'           => $cartItem->quantity,
                'subtotal'           => $itemSubtotal,
            ]);

            if ($finalizeInventoryAndCart) {
                if ($cartItem->variant && $cartItem->variant->stock_quantity >= $cartItem->quantity) {
                    $cartItem->variant->decrement('stock_quantity', $cartItem->quantity);
                }
                if ($cartItem->product && $cartItem->product->track_stock && $cartItem->product->stock_quantity >= $cartItem->quantity) {
                    $cartItem->product->decrement('stock_quantity', $cartItem->quantity);
                }
            }
        }

        OrderAddress::create([
            'order_id'        => $order->id,
            'recipient_name'  => $validated['customer_name'],
            'phone'           => $validated['customer_phone'],
            'street_address'  => $validated['street_address'],
            'apartment_suite' => $validated['apartment_suite'] ?? null,
            'city'            => $validated['city'],
            'state'           => $validated['state'],
            'postal_code'     => $validated['postal_code'],
            'country'         => 'India',
        ]);

        if (Auth::check() && ! empty($validated['save_address'])) {
            Auth::user()->customerAddresses()->create([
                'recipient_name'  => $validated['customer_name'],
                'phone'           => $validated['customer_phone'],
                'street_address'  => $validated['street_address'],
                'apartment_suite' => $validated['apartment_suite'] ?? null,
                'city'            => $validated['city'],
                'state'           => $validated['state'],
                'postal_code'     => $validated['postal_code'],
                'country'         => 'India',
                'is_default'      => Auth::user()->customerAddresses()->count() === 0,
            ]);
        }

        if ($finalizeInventoryAndCart) {
            $this->clearActiveCart();
        }

        return $order;
    }

    protected function clearActiveCart(): void
    {
        if (Auth::check()) {
            Auth::user()->cartItems()->delete();
        } else {
            $sessionId = $this->cartService->getSessionId();
            CartItem::where('session_id', $sessionId)->delete();
        }

        Session::forget('applied_coupon');
    }
}
