<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductVariantImageGroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_variants_have_separate_image_groups_and_can_be_ordered_individually_or_together(): void
    {
        $product = Product::create([
            'name' => 'Sprouted Health Mix',
            'slug' => 'sprouted-health-mix',
            'description' => '18 sprouted grains blend',
            'price' => 349.00,
            'stock_quantity' => 100,
            'is_active' => true,
        ]);

        $v250 = ProductVariant::create([
            'product_id' => $product->id,
            'name' => '250g',
            'sku' => 'HM-250G',
            'price' => 199.00,
            'stock_quantity' => 50,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $v500 = ProductVariant::create([
            'product_id' => $product->id,
            'name' => '500g',
            'sku' => 'HM-500G',
            'price' => 349.00,
            'stock_quantity' => 50,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $v1kg = ProductVariant::create([
            'product_id' => $product->id,
            'name' => '1kg',
            'sku' => 'HM-1KG',
            'price' => 649.00,
            'stock_quantity' => 30,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'product_variant_id' => $v250->id,
            'image_path' => 'products/250g-pack.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'product_variant_id' => $v500->id,
            'image_path' => 'products/500g-pack.jpg',
            'is_primary' => false,
            'sort_order' => 1,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'product_variant_id' => null,
            'image_path' => 'products/shared-ingredients.jpg',
            'is_primary' => false,
            'sort_order' => 2,
        ]);

        $this->assertCount(1, $v250->images);
        $this->assertCount(1, $v500->images);
        $this->assertCount(0, $v1kg->images);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('250g')
            ->assertSee('500g')
            ->assertSee('1kg');

        // Customer adds all 3 variants in the same cart
        $this->postJson(route('cart.add'), ['product_id' => $product->id, 'product_variant_id' => $v250->id, 'quantity' => 1])->assertOk();
        $this->postJson(route('cart.add'), ['product_id' => $product->id, 'product_variant_id' => $v500->id, 'quantity' => 2])->assertOk();
        $res = $this->postJson(route('cart.add'), ['product_id' => $product->id, 'product_variant_id' => $v1kg->id, 'quantity' => 1])->assertOk();

        $this->assertSame(4, $res->json('itemCount'));
        $this->assertSame(3, CartItem::count());

        // Admin variant repeater sync saves multiple images per variant
        $product->syncVariantImagesFromRepeater([
            [
                'id' => $v1kg->id,
                'name' => '1kg',
                'variant_images' => [
                    'products/1kg-front.jpg',
                    'products/1kg-back.jpg',
                ],
            ],
        ]);

        $this->assertCount(2, $v1kg->fresh()->images);
    }
}
