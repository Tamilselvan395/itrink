<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'desktop_image',
        'mobile_image',
        'cta_text',
        'cta_url',
        'secondary_cta_text',
        'secondary_cta_url',
        'is_active',
        'sort_order',
        'starts_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($banner) {
            if (empty($banner->title)) {
                $nextId = (static::max('id') ?? 0) + 1;
                $banner->title = 'Banner #' . $nextId;
            }
        });
    }

    public function getDesktopImageUrlAttribute(): string
    {
        if (empty($this->desktop_image)) {
            return '';
        }
        if (str_starts_with($this->desktop_image, 'http://') || str_starts_with($this->desktop_image, 'https://')) {
            return $this->desktop_image;
        }
        return asset('storage/' . $this->desktop_image);
    }

    public function getMobileImageUrlAttribute(): string
    {
        if (empty($this->mobile_image)) {
            return $this->desktop_image_url;
        }
        if (str_starts_with($this->mobile_image, 'http://') || str_starts_with($this->mobile_image, 'https://')) {
            return $this->mobile_image;
        }
        return asset('storage/' . $this->mobile_image);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }
}
