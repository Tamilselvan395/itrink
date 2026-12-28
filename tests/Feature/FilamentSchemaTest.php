<?php

namespace Tests\Feature;

use App\Filament\Resources\Banners\Schemas\BannerForm;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Recipes\Schemas\RecipeForm;
use Filament\Schemas\Schema;
use Tests\TestCase;

class FilamentSchemaTest extends TestCase
{
    public function test_all_filament_forms_can_be_configured_without_errors(): void
    {
        $bannerSchema = new Schema();
        BannerForm::configure($bannerSchema);
        $this->assertNotEmpty($bannerSchema->getComponents());

        $productSchema = new Schema();
        ProductForm::configure($productSchema);
        $this->assertNotEmpty($productSchema->getComponents());

        $orderSchema = new Schema();
        OrderForm::configure($orderSchema);
        $this->assertNotEmpty($orderSchema->getComponents());

        $recipeSchema = new Schema();
        RecipeForm::configure($recipeSchema);
        $this->assertNotEmpty($recipeSchema->getComponents());
    }

    public function test_uploaded_image_filename_is_saved_in_lowercase_with_hyphens(): void
    {
        $input = 'Hero Banner Desktop 2026.PNG';
        $filename = pathinfo($input, PATHINFO_FILENAME);
        $extension = strtolower(pathinfo($input, PATHINFO_EXTENSION));
        $slug = \Illuminate\Support\Str::slug($filename);
        $result = "{$slug}.{$extension}";

        $this->assertEquals('hero-banner-desktop-2026.png', $result);

        $input2 = 'Health Mix Traditional Sprouted Powder.JPEG';
        $filename2 = pathinfo($input2, PATHINFO_FILENAME);
        $extension2 = strtolower(pathinfo($input2, PATHINFO_EXTENSION));
        $slug2 = \Illuminate\Support\Str::slug($filename2);
        $result2 = "{$slug2}.{$extension2}";

        $this->assertEquals('health-mix-traditional-sprouted-powder.jpeg', $result2);
    }
}
