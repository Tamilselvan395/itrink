<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Render or download an invoice for an authenticated customer's own order.
     */
    public function customerInvoice(Request $request, Order $order): View|Response
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return $this->renderInvoiceResponse(
            $request,
            $order,
            route('account.orders.invoice', ['order' => $order, 'download' => 1]),
            false
        );
    }

    /**
     * Render or download an invoice via a signed URL (for checkout success / guest orders).
     */
    public function signedInvoice(Request $request, string $orderNumber): View|Response
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        return $this->renderInvoiceResponse(
            $request,
            $order,
            $request->fullUrlWithQuery(['download' => 1]),
            false
        );
    }

    /**
     * Render or download an invoice for an Admin / Manager user.
     */
    public function adminInvoice(Request $request, Order $order): View|Response
    {
        $user = Auth::user();
        if (! $user || ! in_array($user->role, ['admin', 'manager'], true)) {
            abort(403, 'Unauthorized');
        }

        return $this->renderInvoiceResponse(
            $request,
            $order,
            route('admin.orders.invoice', ['order' => $order, 'download' => 1]),
            true
        );
    }

    private function renderInvoiceResponse(Request $request, Order $order, string $downloadUrl, bool $isAdmin): View|Response
    {
        $order->loadMissing(['items.product', 'items.variant', 'address']);

        if ($request->boolean('download')) {
            $html = view('invoices.show', [
                'order' => $order,
                'downloadUrl' => $downloadUrl,
                'isDownloadedFile' => true,
                'isAdmin' => $isAdmin,
            ])->render();

            $safeOrderNumber = str_replace(['/', '\\'], '-', $order->order_number);

            return response($html, 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="Invoice-' . $safeOrderNumber . '.html"',
            ]);
        }

        return view('invoices.show', [
            'order' => $order,
            'downloadUrl' => $downloadUrl,
            'isDownloadedFile' => false,
            'isAdmin' => $isAdmin,
        ]);
    }
}
