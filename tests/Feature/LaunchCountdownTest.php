<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LaunchCountdownTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_shows_countdown_before_launch_time_when_enabled(): void
    {
        SiteSetting::current()->update([
            'launch_mode_enabled' => true,
            'launch_at' => Carbon::create(2027, 1, 1, 0, 0, 0),
        ]);

        $this->travelTo(Carbon::create(2026, 12, 10, 22, 30, 0));

        $this->get('/')
            ->assertOk()
            ->assertSee('Something Wholesome Is Sprouting')
            ->assertSee('1 January 2027');

        // Admin panel login remains accessible while countdown is active
        $this->get('/admin/login')->assertOk();
    }

    public function test_storefront_opens_automatically_at_jan_1_2027_midnight(): void
    {
        Product::create([
            'name' => 'Health Mix',
            'slug' => 'health-mix',
            'description' => '18 sprouted grains blend',
            'price' => 299.00,
            'stock_quantity' => 50,
            'is_active' => true,
            'is_featured' => true,
        ]);

        SiteSetting::current()->update([
            'launch_mode_enabled' => true,
            'launch_at' => Carbon::create(2027, 1, 1, 0, 0, 0),
        ]);

        $this->travelTo(Carbon::create(2027, 1, 1, 0, 0, 0));

        $this->get('/')
            ->assertOk()
            ->assertSee('Our Signature Health Mix')
            ->assertDontSee('Something Wholesome Is Sprouting');
    }

    public function test_storefront_opens_immediately_when_admin_turns_countdown_off(): void
    {
        Product::create([
            'name' => 'Health Mix',
            'slug' => 'health-mix',
            'description' => '18 sprouted grains blend',
            'price' => 299.00,
            'stock_quantity' => 50,
            'is_active' => true,
            'is_featured' => true,
        ]);

        SiteSetting::current()->update([
            'launch_mode_enabled' => false,
            'launch_at' => Carbon::create(2027, 1, 1, 0, 0, 0),
        ]);

        $this->travelTo(Carbon::create(2026, 12, 10, 22, 30, 0));

        $this->get('/')
            ->assertOk()
            ->assertSee('Our Signature Health Mix');
    }
}
