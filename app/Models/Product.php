<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'benefits',
        'ingredients',
        'nutritional_info',
        'how_to_use',
        'price',
        'compare_at_price',
        'stock_quantity',
        'track_stock',
        'is_active',
        'is_featured',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'benefits' => 'array',
            'nutritional_info' => 'array',
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'track_stock' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Append newly uploaded image paths to this product's gallery.
     *
     * @param  array<int, string>  $paths
     */
    public function appendUploadedImages(array $paths): void
    {
        $cleanPaths = array_values(array_filter($paths, fn ($path): bool => is_string($path) && $path !== ''));
        if ($cleanPaths === []) {
            return;
        }

        $nextOrder = ((int) $this->images()->max('sort_order')) + 1;
        if ($this->images()->count() === 0) {
            $nextOrder = 0;
        }

        $hasPrimary = $this->images()->where('is_primary', true)->exists();

        foreach ($cleanPaths as $path) {
            if ($this->images()->where('image_path', $path)->exists()) {
                continue;
            }

            $this->images()->create([
                'image_path' => $path,
                'alt_text' => $this->name,
                'is_primary' => ! $hasPrimary,
                'sort_order' => $nextOrder++,
            ]);

            $hasPrimary = true;
        }
    }

    /**
     * Sync per-variant multi-image uploads from the Filament Variants repeater.
     *
     * @param  array<int|string, array<string, mixed>>  $variantsFormData
     */
    public function syncVariantImagesFromRepeater(array $variantsFormData): void
    {
        $hasPrimary = $this->images()->where('is_primary', true)->exists();

        foreach ($variantsFormData as $variantData) {
            if (! is_array($variantData) || ! array_key_exists('variant_images', $variantData)) {
                continue;
            }

            $variant = null;
            if (! empty($variantData['id'])) {
                $variant = $this->variants()->find((int) $variantData['id']);
            } elseif (! empty($variantData['name'])) {
                $variant = $this->variants()->where('name', $variantData['name'])->latest('id')->first();
            }

            if (! $variant) {
                continue;
            }

            $rawFiles = is_array($variantData['variant_images']) ? $variantData['variant_images'] : [];
            $storedPaths = [];

            foreach ($rawFiles as $file) {
                if (is_string($file) && $file !== '') {
                    $storedPaths[] = $file;
                } elseif (is_object($file) && method_exists($file, 'store')) {
                    $storedPaths[] = $file->store('products', 'public');
                }
            }

            $storedPaths = array_values(array_unique($storedPaths));

            $variant->images()
                ->whereNotIn('image_path', $storedPaths === [] ? ['__none__'] : $storedPaths)
                ->delete();

            foreach ($storedPaths as $index => $path) {
                $existing = $variant->images()->where('image_path', $path)->first();

                if ($existing) {
                    $existing->update(['sort_order' => $index]);
                    continue;
                }

                $this->images()->create([
                    'product_variant_id' => $variant->id,
                    'image_path' => $path,
                    'alt_text' => $this->name . ' - ' . $variant->name,
                    'is_primary' => ! $hasPrimary,
                    'sort_order' => $index,
                ]);

                $hasPrimary = true;
            }
        }
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->compare_at_price && $this->compare_at_price > $this->price) {
            return (int) round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
        }
        return null;
    }
}
