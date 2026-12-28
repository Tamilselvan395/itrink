<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderAddress extends Model
{
    protected $fillable = [
        'order_id',
        'recipient_name',
        'phone',
        'street_address',
        'apartment_suite',
        'city',
        'state',
        'postal_code',
        'country',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getFormattedAddressAttribute(): string
    {
        $parts = [
            $this->recipient_name,
            $this->street_address,
            $this->apartment_suite,
            $this->city . ', ' . $this->state . ' - ' . $this->postal_code,
            $this->country,
            'Phone: ' . $this->phone,
        ];

        return implode("\n", array_filter($parts));
    }
}
