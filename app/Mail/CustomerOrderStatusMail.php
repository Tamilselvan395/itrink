<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomerOrderStatusMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Order $order,
        public string $previousStatus = ''
    ) {}

    public function envelope(): Envelope
    {
        $siteName = (string) Setting::get('site_name', 'Itrink');
        $statusLabel = ucfirst((string) $this->order->status);

        return new Envelope(
            subject: 'Order #' . $this->order->order_number . ' is now ' . $statusLabel . ' - ' . $siteName,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-customer-status',
        );
    }
}
