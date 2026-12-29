<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class RazorpayService
{
    public function isConfigured(): bool
    {
        return filled($this->getKeyId()) && filled($this->getKeySecret());
    }

    public function getKeyId(): string
    {
        return (string) config('services.razorpay.key_id', '');
    }

    protected function getKeySecret(): string
    {
        return (string) config('services.razorpay.key_secret', '');
    }

    /**
     * Create a Razorpay order via REST API.
     *
     * @param  array<string, mixed>  $notes
     * @return array<string, mixed>
     */
    public function createOrder(float $amountInInr, string $receipt, array $notes = []): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Razorpay API credentials are not configured.');
        }

        $amountInPaise = (int) round($amountInInr * 100);

        $response = Http::withBasicAuth($this->getKeyId(), $this->getKeySecret())
            ->withOptions([
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                ],
            ])
            ->acceptJson()
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'receipt' => $receipt,
                'notes' => $notes,
            ]);

        if (! $response->successful()) {
            $message = $response->json('error.description') ?? 'Unable to initialize Razorpay payment.';
            throw new RuntimeException($message);
        }

        return $response->json();
    }

    public function verifySignature(string $razorpayOrderId, string $razorpayPaymentId, string $razorpaySignature): bool
    {
        $secret = $this->getKeySecret();
        if ($secret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $secret);

        return hash_equals($expected, $razorpaySignature);
    }
}
