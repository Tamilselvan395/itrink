<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();
        $recentOrders = Order::where('user_id', $user->id)
            ->orderByDesc('placed_at')
            ->limit(5)
            ->get();

        return view('account.dashboard', compact('user', 'recentOrders'));
    }

    public function orders(): View
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderByDesc('placed_at')
            ->paginate(10);

        return view('account.orders', compact('orders'));
    }

    public function orderDetail(Order $order): View|RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $order->load('items.product.images', 'items.variant', 'address');

        return view('account.order-detail', compact('order'));
    }

    public function profile(): View
    {
        $user = Auth::user();

        return view('account.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function addresses(): View
    {
        $addresses = Auth::user()->customerAddresses()->get();

        return view('account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $this->validateAddress($request);

        Auth::user()->customerAddresses()->create($validated);

        return back()->with('success', 'Address added successfully.');
    }

    public function updateAddress(Request $request, CustomerAddress $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $this->validateAddress($request);
        $address->update($validated);

        return back()->with('success', 'Address updated successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateAddress(Request $request): array
    {
        $validated = $request->validate([
            'type'            => ['nullable', 'string', 'in:home,work,other,shipping,billing,both'],
            'recipient_name'  => ['required', 'string', 'max:255'],
            'phone'           => ['required', 'string', 'max:30'],
            'street_address'  => ['required', 'string', 'max:255'],
            'apartment_suite' => ['nullable', 'string', 'max:255'],
            'city'            => ['required', 'string', 'max:100'],
            'state'           => ['required', 'string', 'max:100'],
            'postal_code'     => ['required', 'string', 'max:20'],
            'country'         => ['nullable', 'string', 'max:100'],
        ]);

        if (empty($validated['type'])) {
            $validated['type'] = 'home';
        }
        if (empty($validated['country'])) {
            $validated['country'] = 'India';
        }

        return $validated;
    }

    public function deleteAddress(CustomerAddress $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $address->delete();

        return back()->with('success', 'Address removed.');
    }

    public function setDefaultAddress(CustomerAddress $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Clear existing default
        Auth::user()->customerAddresses()->update(['is_default' => false]);

        $address->update(['is_default' => true]);

        return back()->with('success', 'Default address updated.');
    }
}
