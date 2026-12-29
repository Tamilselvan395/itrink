<?php

namespace App\Services;

use App\Mail\AdminOrderNotificationMail;
use App\Mail\CustomerOrderConfirmationMail;
use App\Mail\CustomerOrderStatusMail;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderNotificationService
{
    /**
     * All supported order fulfillment statuses.
     *
     * @var array<string, string>
     */
    public const ALL_STATUSES = [
        'pending'    => 'Pending',
        'confirmed'  => 'Confirmed',
        'processing' => 'Processing',
        'shipped'    => 'Shipped',
        'delivered'  => 'Delivered',
        'cancelled'  => 'Cancelled',
        'refunded'   => 'Refunded',
    ];

    protected static bool $suppressStatusNotifications = false;

    /**
     * Execute a callback without triggering status-change notifications.
     */
    public static function withoutStatusNotifications(callable $callback): mixed
    {
        $previous = static::$suppressStatusNotifications;
        static::$suppressStatusNotifications = true;

        try {
            return $callback();
        } finally {
            static::$suppressStatusNotifications = $previous;
        }
    }

    public static function isStatusNotificationSuppressed(): bool
    {
        return static::$suppressStatusNotifications;
    }

    /**
     * Resolve all valid admin notification email addresses from settings.
     *
     * @return list<string>
     */
    public function getAdminEmails(): array
    {
        $raw = (string) Setting::get('admin_order_emails', '');

        if (trim($raw) === '') {
            $fallback = trim((string) Setting::get('contact_email', ''));

            return filter_var($fallback, FILTER_VALIDATE_EMAIL) ? [$fallback] : [];
        }

        $parts = preg_split('/[\s,;]+/', $raw, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $valid = [];
        foreach ($parts as $email) {
            $email = trim($email);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $valid[strtolower($email)] = $email;
            }
        }

        return array_values($valid);
    }

    /**
     * @return list<string>
     */
    public function getConfiguredStatuses(string $settingKey): array
    {
        $raw = Setting::get($settingKey);

        if ($raw === null || $raw === '') {
            return array_keys(self::ALL_STATUSES);
        }

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_intersect(array_keys(self::ALL_STATUSES), $decoded));
            }

            $parts = array_filter(array_map('trim', explode(',', $raw)));

            return array_values(array_intersect(array_keys(self::ALL_STATUSES), $parts));
        }

        return array_keys(self::ALL_STATUSES);
    }

    public function sendOrderPlacedNotifications(Order $order): void
    {
        $order->loadMissing(['items', 'address']);

        if ($this->isEnabled('notify_customer_on_new_order', true) && filter_var($order->customer_email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($order->customer_email)->send(new CustomerOrderConfirmationMail($order));
            } catch (\Throwable $e) {
                Log::warning('Failed to send customer order confirmation email', [
                    'order_number' => $order->order_number,
                    'email'        => $order->customer_email,
                    'error'        => $e->getMessage(),
                ]);
            }
        }

        $adminEmails = $this->getAdminEmails();
        if ($this->isEnabled('notify_admin_on_new_order', true) && $adminEmails !== []) {
            try {
                Mail::to($adminEmails)->send(new AdminOrderNotificationMail($order, 'new'));
            } catch (\Throwable $e) {
                Log::warning('Failed to send admin new order notification email', [
                    'order_number' => $order->order_number,
                    'emails'       => $adminEmails,
                    'error'        => $e->getMessage(),
                ]);
            }
        }
    }

    public function sendOrderStatusNotifications(Order $order, string $previousStatus): void
    {
        if (static::$suppressStatusNotifications || $order->status === $previousStatus) {
            return;
        }

        $order->loadMissing(['items', 'address']);

        $customerStatuses = $this->getConfiguredStatuses('customer_notify_statuses');
        if (
            $this->isEnabled('notify_customer_on_status_change', true)
            && in_array($order->status, $customerStatuses, true)
            && filter_var($order->customer_email, FILTER_VALIDATE_EMAIL)
        ) {
            try {
                Mail::to($order->customer_email)->send(new CustomerOrderStatusMail($order, $previousStatus));
            } catch (\Throwable $e) {
                Log::warning('Failed to send customer order status email', [
                    'order_number' => $order->order_number,
                    'status'       => $order->status,
                    'email'        => $order->customer_email,
                    'error'        => $e->getMessage(),
                ]);
            }
        }

        $adminStatuses = $this->getConfiguredStatuses('admin_notify_statuses');
        $adminEmails = $this->getAdminEmails();
        if (
            $this->isEnabled('notify_admin_on_status_change', true)
            && in_array($order->status, $adminStatuses, true)
            && $adminEmails !== []
        ) {
            try {
                Mail::to($adminEmails)->send(new AdminOrderNotificationMail($order, 'status', $previousStatus));
            } catch (\Throwable $e) {
                Log::warning('Failed to send admin order status notification email', [
                    'order_number' => $order->order_number,
                    'status'       => $order->status,
                    'emails'       => $adminEmails,
                    'error'        => $e->getMessage(),
                ]);
            }
        }
    }

    protected function isEnabled(string $key, bool $default): bool
    {
        $val = Setting::get($key, $default ? '1' : '0');

        return filter_var($val, FILTER_VALIDATE_BOOLEAN);
    }
}
