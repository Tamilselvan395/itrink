<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'product_variant_id',
        'image_path',
        'alt_text',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'product_variant_id' => 'integer',
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return '';
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return asset('storage/' . ltrim($this->image_path, '/'));
    }

    /**
     * Return file metadata for the admin gallery inspector.
     *
     * @return array{filename: string, format: string, dimensions: string, size: string, added_at: string}
     */
    public function getFileDetails(): array
    {
        $filename = basename((string) parse_url((string) $this->image_path, PHP_URL_PATH)) ?: 'image';
        $format = strtoupper(pathinfo($filename, PATHINFO_EXTENSION) ?: 'IMG');
        $dimensions = '—';
        $size = '—';

        if (
            ! empty($this->image_path)
            && ! str_starts_with($this->image_path, 'http://')
            && ! str_starts_with($this->image_path, 'https://')
            && Storage::disk('public')->exists($this->image_path)
        ) {
            $fullPath = Storage::disk('public')->path($this->image_path);
            $bytes = Storage::disk('public')->size($this->image_path);
            $size = $bytes >= 1048576
                ? number_format($bytes / 1048576, 2) . ' MB'
                : number_format($bytes / 1024, 2) . ' KB';

            $info = @getimagesize($fullPath);
            if (is_array($info) && isset($info[0], $info[1])) {
                $dimensions = $info[0] . ' × ' . $info[1];
            }
        } elseif (str_starts_with((string) $this->image_path, 'http')) {
            $format = 'URL';
        }

        return [
            'filename' => $filename,
            'format' => $format,
            'dimensions' => $dimensions,
            'size' => $size,
            'added_at' => $this->created_at?->format('j M Y') ?? now()->format('j M Y'),
        ];
    }
}
