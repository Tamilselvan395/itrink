<?php

namespace Database\Seeders;

use App\Models\Policy;
use Illuminate\Database\Seeder;

class PolicySeeder extends Seeder
{
    public function run(): void
    {
        $policies = [
            [
                'title' => 'Shipping & Delivery Policy',
                'slug' => 'shipping-policy',
                'badge' => 'Legal Documentation',
                'sort_order' => 1,
                'show_in_footer' => true,
                'is_active' => true,
                'content' => '<h2>1. Shipping Coverage &amp; Timelines</h2>
<p>We deliver across all serviceable pin codes in India via premium courier partners. Orders placed before 1:00 PM IST are dispatched on the same business day.</p>
<ul>
    <li><strong>Metro Cities:</strong> 2 to 4 business days.</li>
    <li><strong>Rest of India:</strong> 4 to 6 business days.</li>
</ul>
<h2>2. Shipping Charges</h2>
<p>All orders above ₹499 qualify for <strong>FREE Standard Shipping</strong>. For orders below ₹499, a nominal flat delivery fee of ₹50 is applied at checkout.</p>',
            ],
            [
                'title' => 'Returns & Refund Policy',
                'slug' => 'returns-refund-policy',
                'badge' => 'Legal Documentation',
                'sort_order' => 2,
                'show_in_footer' => true,
                'is_active' => true,
                'content' => '<h2>1. 7-Day Easy Replacement Guarantee</h2>
<p>Because Health Mix is an artisanal food product, we prioritize hygiene and safety. If you receive a jar that is damaged during transit, tampered with, or expired, please reach out to us at <code>care@healthmix.com</code> with photos within 7 days of delivery.</p>
<h2>2. Refund Processing</h2>
<p>Approved refunds for prepaid orders will be credited back to your original payment method within 5 to 7 business days.</p>',
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'badge' => 'Legal Documentation',
                'sort_order' => 3,
                'show_in_footer' => true,
                'is_active' => true,
                'content' => '<h2>1. Information We Collect</h2>
<p>We collect information you provide directly when creating an account, making a purchase, subscribing to our newsletter, or contacting customer support (such as your name, shipping address, email address, phone number, and order details).</p>
<h2>2. How We Use Your Data</h2>
<p>Your data is used solely to process orders, arrange shipment, communicate delivery updates, send requested promotional materials, and prevent fraudulent transactions. We never sell your personal data to third parties.</p>
<h2>3. Security Standards</h2>
<p>All sensitive checkout transmissions are encrypted using standard 256-bit SSL protocols. Online payments are handled securely through PCI-DSS compliant payment gateways.</p>',
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-and-conditions',
                'badge' => 'Legal Documentation',
                'sort_order' => 4,
                'show_in_footer' => true,
                'is_active' => true,
                'content' => '<h2>1. Acceptance of Terms</h2>
<p>By accessing or purchasing from the Health Mix website, you agree to be bound by these Terms and Conditions. All prices listed are in Indian Rupees (INR) and inclusive of applicable taxes.</p>
<h2>2. Product Authenticity</h2>
<p>We guarantee 100% natural, unadulterated ingredients. Always inspect the allergen declaration (contains wheat, tree nuts) before consuming.</p>',
            ],
        ];

        foreach ($policies as $policy) {
            Policy::updateOrCreate(
                ['slug' => $policy['slug']],
                $policy
            );
        }
    }
}
