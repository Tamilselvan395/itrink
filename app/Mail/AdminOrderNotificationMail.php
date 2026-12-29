<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminOrderNotificationMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Order $order,
        public string $eventType = 'new',
        public string $previousStatus = ''
    ) {}

    public function envelope(): Envelope
    {
        if ($this->eventType === 'status') {
            $statusLabel = ucfirst((string) $this->order->status);
            $subject = '[Order ' . $statusLabel . '] #' . $this->order->order_number . ' - ' . $this->order->customer_name;
        } else {
            $total = '₹' . number_format((float) $this->order->total_amount, 2);
            $subject = '[New Order] #' . $this->order->order_number . ' (' . $total . ') - ' . $this->order->customer_name;
        }

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-admin-notification',
        );
    }
}
