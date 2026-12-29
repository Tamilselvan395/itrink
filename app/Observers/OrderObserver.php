<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\OrderNotificationService;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $previousStatus = (string) $order->getOriginal('status');

        app(OrderNotificationService::class)->sendOrderStatusNotifications($order, $previousStatus);
    }
}
