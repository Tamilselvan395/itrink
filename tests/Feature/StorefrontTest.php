<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Recipe;
use App\Models\RecipeCategory;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::create([
            'name' => 'Health Mix Traditional Sprouted Powder',
            'slug' => 'health-mix-traditional-sprouted-powder',
            'price' => 349.00,
            'compare_at_price' => 399.00,
            'stock_quantity' => 50,
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'name' => '500g Eco Jar',
            'price' => 349.00,
            'stock_quantity' => 50,
            'is_default' => true,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Nutrient-Dense Daily Fuel',
            'desktop_image' => 'https://example.com/desktop.jpg',
            'mobile_image' => 'https://example.com/mobile.jpg',
            'is_active' => true,
        ]);

        Video::create([
            'title' => 'How to Prepare 3-Min Morning Porridge',
            'thumbnail_image' => 'https://example.com/thumb.jpg',
            'video_source' => 'youtube',
            'video_url' => 'https://www.youtube.com/watch?v=test',
            'is_active' => true,
        ]);

        $category = RecipeCategory::create([
            'name' => 'Breakfast',
            'slug' => 'breakfast',
        ]);

        Recipe::create([
            'recipe_category_id' => $category->id,
            'product_id' => $this->product->id,
            'title' => 'Creamy Almond Porridge',
            'slug' => 'creamy-almond-porridge',
            'image' => 'https://example.com/recipe.jpg',
            'ingredients' => ['Health Mix', 'Milk', 'Jaggery'],
            'instructions' => ['Boil milk', 'Mix powder', 'Serve'],
            'is_published' => true,
        ]);
    }

    public function test_homepage_loads_successfully_with_all_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Health Mix');
        $response->assertSee('Our Signature Health Mix');
        $response->assertSee('https://example.com/desktop.jpg');
        $response->assertDontSee('See Health Mix in Action');
        $response->assertDontSee('Wholesome Recipes');
    }

    public function test_product_detail_page_loads_with_variants_and_pricing(): void
    {
        $response = $this->get('/products/' . $this->product->slug);

        $response->assertStatus(200);
        $response->assertSee($this->product->name);
        $response->assertSee('349.00');
    }

    public function test_cart_item_can_be_added_and_viewed(): void
    {
        $response = $this->post('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect();

        $cartResponse = $this->get('/cart');
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee($this->product->name);
    }

    public function test_cart_set_quantity_can_increment_and_remove(): void
    {
        $response = $this->postJson('/cart/set-quantity', [
            'product_id' => $this->product->id,
            'quantity' => 3,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'quantity' => 3,
            'itemCount' => 3,
        ]);

        // Reduce to 0 to remove
        $removeResponse = $this->postJson('/cart/set-quantity', [
            'product_id' => $this->product->id,
            'quantity' => 0,
        ]);

        $removeResponse->assertStatus(200);
        $removeResponse->assertJson([
            'success' => true,
            'quantity' => 0,
            'itemCount' => 0,
        ]);
    }

    public function test_recipes_catalog_and_detail_load(): void
    {
        $this->get('/recipes')->assertStatus(200)->assertSee('Creamy Almond Porridge');
        $this->get('/recipes/creamy-almond-porridge')->assertStatus(200)->assertSee('Creamy Almond Porridge');
    }

    public function test_video_showcase_loads(): void
    {
        $this->get('/videos')->assertStatus(200)->assertSee('How to Prepare 3-Min Morning Porridge');
    }
}
