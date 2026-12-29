<?php

namespace App\Models;

use App\Observers\OrderObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy([OrderObserver::class])]
class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'subtotal',
        'discount_amount',
        'discount_code',
        'shipping_fee',
        'tax_amount',
        'total_amount',
        'currency',
        'status',
        'payment_method',
        'payment_status',
        'payment_transaction_id',
        'shipping_courier',
        'tracking_number',
        'customer_notes',
        'admin_notes',
        'traffic_source',
        'session_count',
        'first_visit_at',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'referrer_url',
        'landing_page',
        'placed_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'session_count' => 'integer',
            'first_visit_at' => 'datetime',
            'placed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address(): HasOne
    {
        return $this->hasOne(OrderAddress::class);
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderBy('placed_at', 'desc');
    }

    public function getFormattedTotalAttribute(): string
    {
        return '₹' . number_format((float) $this->total_amount, 2);
    }

    /**
     * Compute the Indian tax/financial year code (April 1 - March 31), e.g., "26-27".
     */
    public static function financialYearCode(?\Carbon\CarbonInterface $date = null): string
    {
        $date = $date ?? now();

        if ($date->month >= 4) {
            $startYear = $date->year % 100;
            $endYear = ($date->year + 1) % 100;
        } else {
            $startYear = ($date->year - 1) % 100;
            $endYear = $date->year % 100;
        }

        return sprintf('%02d-%02d', $startYear, $endYear);
    }

    /**
     * Generate the next sequential order/invoice number for the active tax calendar year: ITK/26-27/001.
     */
    public static function generateOrderNumber(?\Carbon\CarbonInterface $date = null): string
    {
        $fy = static::financialYearCode($date);
        $prefix = 'ITK/' . $fy . '/';

        $existing = static::where('order_number', 'like', $prefix . '%')
            ->pluck('order_number');

        $maxSeq = 0;
        foreach ($existing as $num) {
            $suffix = substr((string) $num, strlen($prefix));
            if (ctype_digit($suffix)) {
                $maxSeq = max($maxSeq, (int) $suffix);
            }
        }

        return $prefix . str_pad((string) ($maxSeq + 1), 3, '0', STR_PAD_LEFT);
    }
}
