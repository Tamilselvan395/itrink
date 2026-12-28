<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Discount;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Recipe;
use App\Models\RecipeCategory;
use App\Models\Setting;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Test Customers
        User::updateOrCreate(
            ['email' => 'admin@healthmix.com'],
            [
                'name' => 'Health Mix Admin',
                'phone' => '+91 98765 43210',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Priya Sharma',
                'phone' => '+91 98123 45678',
                'role' => 'customer',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Signature Product
        $product = Product::updateOrCreate(
            ['slug' => 'health-mix-traditional-sprouted-powder'],
            [
                'name' => 'Health Mix Traditional Sprouted Health Powder',
                'sku' => 'HM-SPROUT-01',
                'short_description' => 'A wholesome artisanal blend of 18 sprouted grains, millets, pulses, and roasted dry fruits. Crafted without preservatives, artificial flavors, or refined sugars.',
                'description' => 'Health Mix Traditional Sprouted Health Powder is an ancestral recipe perfected for modern living. We source organic whole grains, sprout them under controlled conditions to unlock maximum bioavailability and digestive enzymes, slow-roast each grain to golden perfection, and stone-grind them with premium almonds, cashews, and aromatic cardamom. Perfect for infants above 8 months, growing children, busy professionals, and seniors seeking wholesome sustained energy.',
                'benefits' => [],
                'ingredients' => 'Sprouted Ragi (Finger Millet), Sprouted Green Gram, Sprouted Wheat, Roasted Bengal Gram, Almonds, Cashews, Cardamom, Foxtail Millet, Little Millet, Kodo Millet, Pearl Millet, Barley, Rolled Oats, Traditional Red Rice, Black Gram, Fenugreek Seeds, Sun-Dried Ginger, and Walnuts.',
                'nutritional_info' => [
                    'Energy' => '388 kcal',
                    'Protein' => '14.2 g',
                    'Dietary Fiber' => '9.8 g',
                    'Carbohydrates' => '68.5 g',
                    'Natural Good Fats' => '4.6 g',
                    'Iron' => '5.4 mg',
                    'Calcium' => '182 mg',
                    'Added Sugar' => '0 g',
                ],
                'how_to_use' => "1. Dissolve 2 tablespoons (approx 30g) of Health Mix powder in 200ml of cold water or milk without lumps.\n2. Place on medium flame and bring to a gentle boil, stirring continuously for 3-5 minutes until rich and thick.\n3. Add country jaggery, pure honey, or a pinch of rock salt to taste.\n4. Serve warm as an invigorating breakfast porridge or bedtime nourishing drink.",
                'price' => 349.00,
                'compare_at_price' => 399.00,
                'stock_quantity' => 150,
                'track_stock' => true,
                'is_active' => true,
                'is_featured' => true,
                'seo_title' => 'Health Mix Traditional Sprouted Health Powder | 100% Natural',
                'seo_description' => 'Buy pure 18 sprouted grain Health Mix online. Wholesome organic nutrition with zero sugar, rich in natural iron, protein and fiber for the whole family.',
            ]
        );

        // Product Variants
        ProductVariant::updateOrCreate(
            ['product_id' => $product->id, 'sku' => 'HM-500G'],
            [
                'name' => '500g',
                'price' => 299.00,
                'compare_at_price' => 399.00,
                'stock_quantity' => 85,
                'is_default' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        ProductVariant::updateOrCreate(
            ['product_id' => $product->id, 'sku' => 'HM-1KG'],
            [
                'name' => '1kg',
                'price' => 499.00,
                'compare_at_price' => 749.00,
                'stock_quantity' => 50,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        ProductVariant::updateOrCreate(
            ['product_id' => $product->id, 'sku' => 'HM-250G'],
            [
                'name' => '250g',
                'price' => 199.00,
                'compare_at_price' => 229.00,
                'stock_quantity' => 100,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        // Product Images
        ProductImage::updateOrCreate(
            ['product_id' => $product->id, 'sort_order' => 0],
            [
                'image_path' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80',
                'alt_text' => 'Health Mix Traditional Sprouted Jar Front View',
                'is_primary' => true,
            ]
        );

        ProductImage::updateOrCreate(
            ['product_id' => $product->id, 'sort_order' => 1],
            [
                'image_path' => 'https://images.unsplash.com/photo-1505576399279-565b52d4ac71?auto=format&fit=crop&w=800&q=80',
                'alt_text' => 'Health Mix Grains and Raw Sprouted Ingredients',
                'is_primary' => false,
            ]
        );

        ProductImage::updateOrCreate(
            ['product_id' => $product->id, 'sort_order' => 2],
            [
                'image_path' => 'https://images.unsplash.com/photo-1514733670139-4d87a1941d55?auto=format&fit=crop&w=800&q=80',
                'alt_text' => 'Prepared Warm Health Mix Porridge with Roasted Almonds',
                'is_primary' => false,
            ]
        );

        // 3. Homepage Banners
        Banner::updateOrCreate(
            ['title' => 'Nutrient-Dense Daily Fuel For The Entire Family'],
            [
                'subtitle' => 'Handcrafted traditional blend of 18 sprouted grains, millets, and roasted nuts for sustained vitality and gut wellness.',
                'desktop_image' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1600&q=80',
                'mobile_image' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=750&q=80',
                'cta_text' => 'Shop Our Blend',
                'cta_url' => '#our-product',
                'secondary_cta_text' => 'Explore Recipes',
                'secondary_cta_url' => '#recipes',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        // 4. Video Showcase (4 Videos initially)
        $videos = [
            [
                'title' => 'How to Prepare 3-Min Morning Porridge',
                'description' => 'A step-by-step visual guide to cooking smooth, lump-free traditional porridge.',
                'thumbnail_image' => 'https://images.unsplash.com/photo-1514733670139-4d87a1941d55?auto=format&fit=crop&w=600&q=80',
                'video_source' => 'youtube',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => '2:15',
                'sort_order' => 1,
            ],
            [
                'title' => '3 Delicious Daily Breakfast Shakes',
                'description' => 'Upgrade your morning routine with healthy, high-fiber smoothies for all ages.',
                'thumbnail_image' => 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?auto=format&fit=crop&w=600&q=80',
                'video_source' => 'youtube',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => '1:45',
                'sort_order' => 2,
            ],
            [
                'title' => 'Pediatrician on Natural Child Nutrition',
                'description' => 'Why sprouted grains outperform packaged synthetic infant foods in bio-availability.',
                'thumbnail_image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=600&q=80',
                'video_source' => 'youtube',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => '3:20',
                'sort_order' => 3,
            ],
            [
                'title' => 'Behind The Farm: Our Sprouting Process',
                'description' => 'See how we traditional sprout, shade-dry, and slow-roast our organic ingredients.',
                'thumbnail_image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=600&q=80',
                'video_source' => 'youtube',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => '2:05',
                'sort_order' => 4,
            ],
        ];

        foreach ($videos as $v) {
            Video::updateOrCreate(['title' => $v['title']], $v);
        }

        // 5. Recipe Categories & Recipes
        $catBreakfast = RecipeCategory::updateOrCreate(['slug' => 'breakfast'], ['name' => 'Energizing Breakfast']);
        $catSnacks = RecipeCategory::updateOrCreate(['slug' => 'snacks'], ['name' => 'Healthy Snacks']);
        $catFitness = RecipeCategory::updateOrCreate(['slug' => 'fitness'], ['name' => 'Pre & Post Workout']);

        Recipe::updateOrCreate(
            ['slug' => 'creamy-almond-health-porridge'],
            [
                'recipe_category_id' => $catBreakfast->id,
                'product_id' => $product->id,
                'title' => 'Creamy Almond & Jaggery Porridge',
                'short_description' => 'A soothing, warm breakfast bowl topped with roasted almonds, chia seeds, and pure organic country jaggery.',
                'image' => 'https://images.unsplash.com/photo-1514733670139-4d87a1941d55?auto=format&fit=crop&w=700&q=80',
                'prep_time_minutes' => 5,
                'cook_time_minutes' => 8,
                'servings' => '2 servings',
                'ingredients' => [
                    '3 tbsp Health Mix Traditional Powder',
                    '250 ml pure whole milk or almond milk',
                    '1 tbsp grated organic jaggery or palm sugar',
                    '6-8 crushed almonds and pistachios',
                    'A tiny pinch of green cardamom powder',
                ],
                'instructions' => [
                    'Whisk 3 tbsp Health Mix in 100ml cold milk until completely smooth.',
                    'Heat remaining 150ml milk in a saucepan over medium heat.',
                    'Pour the slurry into the warm milk, stirring constantly with a whisk to prevent lumps.',
                    'Simmer gently for 4 minutes until thick, glossy, and fragrant.',
                    'Turn off the flame, stir in jaggery and cardamom, top with roasted nuts, and serve warm.',
                ],
                'nutritional_highlights' => [
                    'Calories' => '220 kcal',
                    'Protein' => '8.5 g',
                    'Calcium' => '210 mg',
                ],
                'is_featured' => true,
                'is_published' => true,
            ]
        );

        Recipe::updateOrCreate(
            ['slug' => 'banana-health-mix-power-shake'],
            [
                'recipe_category_id' => $catFitness->id,
                'product_id' => $product->id,
                'title' => 'Banana & Peanut Butter Power Smoothie',
                'short_description' => 'A 3-minute high-protein morning shake that keeps you full and energized for hours.',
                'image' => 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?auto=format&fit=crop&w=700&q=80',
                'prep_time_minutes' => 3,
                'cook_time_minutes' => 0,
                'servings' => '1 tall glass',
                'ingredients' => [
                    '2 tbsp Health Mix Powder (pre-cooked or boiled into quick paste)',
                    '1 ripe banana, sliced and frozen',
                    '1 tbsp natural unsweetened peanut butter',
                    '200 ml chilled milk or oat milk',
                    '1 tsp chia seeds for topping',
                ],
                'instructions' => [
                    'Add banana slices, peanut butter, milk, and Health Mix into a blender jar.',
                    'Blend on high speed for 45 seconds until thick and frothy.',
                    'Pour into a tall glass, sprinkle with chia seeds, and enjoy immediately.',
                ],
                'nutritional_highlights' => [
                    'Calories' => '310 kcal',
                    'Protein' => '13 g',
                    'Potassium' => '450 mg',
                ],
                'is_featured' => true,
                'is_published' => true,
            ]
        );

        Recipe::updateOrCreate(
            ['slug' => 'no-bake-health-mix-energy-ladoos'],
            [
                'recipe_category_id' => $catSnacks->id,
                'product_id' => $product->id,
                'title' => 'No-Bake Health Mix Energy Bites',
                'short_description' => 'Nutritious bite-sized energy balls made with dates, ghee, and roasted Health Mix. Perfect afternoon snack for kids.',
                'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=700&q=80',
                'prep_time_minutes' => 15,
                'cook_time_minutes' => 5,
                'servings' => '12 bites',
                'ingredients' => [
                    '1 cup Health Mix Powder',
                    '1/2 cup soft Medjool dates, pitted',
                    '2 tbsp melted pure A2 cow ghee',
                    '2 tbsp finely chopped walnuts and cashews',
                    '1 tbsp toasted sesame seeds',
                ],
                'instructions' => [
                    'Dry roast Health Mix powder on low heat for 3 minutes until warm and nutty.',
                    'Pulse dates in a food processor until a soft paste forms.',
                    'Combine roasted powder, date paste, warm ghee, and chopped nuts in a mixing bowl.',
                    'Roll into 12 small round balls while still warm.',
                    'Roll over toasted sesame seeds. Store in an airtight container for up to 2 weeks.',
                ],
                'nutritional_highlights' => [
                    'Calories' => '85 kcal/bite',
                    'Iron' => '1.8 mg',
                    'Natural Sugar' => 'Zero added',
                ],
                'is_featured' => true,
                'is_published' => true,
            ]
        );

        // 6. Promotional Discounts
        Discount::updateOrCreate(
            ['code' => 'HEALTH10'],
            [
                'type' => 'percentage',
                'value' => 10.00,
                'min_order_amount' => 499.00,
                'usage_limit' => 1000,
                'is_active' => true,
            ]
        );

        Discount::updateOrCreate(
            ['code' => 'WELCOME50'],
            [
                'type' => 'fixed',
                'value' => 50.00,
                'min_order_amount' => 349.00,
                'usage_limit' => 500,
                'is_active' => true,
            ]
        );

        // 7. Site Settings
        $settings = [
            'site_name' => 'Health Mix',
            'site_tagline' => '100% Natural Ancestral Nutrition',
            'announcement_text' => '🌿 Free Delivery on all prepaid orders above ₹499 | Use Code: HEALTH10 for 10% OFF',
            'announcement_active' => '1',
            'announcement_link' => '#our-product',
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
            'free_shipping_threshold' => '499.00',
            'standard_shipping_fee' => '50.00',
            'contact_phone' => '+91 98765 43210',
            'contact_email' => 'care@healthmix.com',
            'contact_address' => 'Plot 42, Organic Agro Valley, Coimbatore, Tamil Nadu, 641001, India',
            'social_instagram' => 'https://instagram.com/healthmix',
            'social_youtube' => 'https://youtube.com/@healthmix',
            'social_facebook' => 'https://facebook.com/healthmix',
            'footer_description' => 'Health Mix is committed to reviving authentic traditional nutrition with 100% natural, chemical-free sprouted grains and millets for modern vibrant living.',
        ];

        foreach ($settings as $key => $val) {
            Setting::set($key, $val);
        }
    }
}
