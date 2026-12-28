# Health Mix E-commerce Website — Complete Development Plan

## 1. Executive Summary

**Health Mix** is a premium direct-to-consumer (D2C) e-commerce brand specializing in wholesome, natural, nutrient-dense health foods. This document outlines the complete architectural, technical, functional, and design strategy to build a modern, high-converting, and responsive web application on top of the existing Laravel codebase at `D:\laravel\health-mix`.

The platform is designed to launch initially as a high-impact **single-product showcase and storefront**, while maintaining an extensible, scalable database and catalog structure that seamlessly supports a multi-product catalog, product variants (pack sizes), recipe integration, video marketing, customer self-service, and full administrative governance via Filament.

---

## 2. Technical Stack & Current Codebase Audit

### 2.1 Current Codebase State (Audit Findings)
* **PHP Runtime:** PHP 8.3.30 (verified).
* **Framework:** Laravel 13.17 (`laravel/framework`).
* **Admin Framework:** Filament `~5.0` (`filament/filament` and subpackages installed in `composer.json`).
* **Frontend Assets:**
  - Tailwind CSS v4 (`@tailwindcss/vite` ^4.0.0, `@import 'tailwindcss';` in `resources/css/app.css`).
  - Vite 8.0 (`laravel-vite-plugin` ^3.1, Bunny Fonts loader for `Instrument Sans`).
  - Livewire 3 / Alpine.js (bundled with Filament dependencies).
* **AI & Guidelines Infrastructure:**
  - Laravel Boost 2.10 installed with local MCP integration (`php artisan boost:mcp`).
  - Inspo MCP configured at `https://inspomcp.dev/api/mcp` for real-world UI/UX design tokens and component archetypes.
* **Database Configuration Status:**
  - `.env` is currently set to `DB_CONNECTION=sqlite`.
  - The project specification requires **MySQL**.
  - Migrations exist only for default users, cache, and jobs. No application models or tables have been migrated yet.
  - Filament Admin Panel Provider is not yet registered (needs `php artisan filament:install --panels`).

### 2.2 Architectural Decisions
1. **Frontend Architecture:**
   - Server-rendered Laravel Blade templates combined with Tailwind CSS v4 for lightning-fast First Contentful Paint (FCP) and optimal SEO indexing.
   - Alpine.js for lightweight client-side micro-interactions: mobile navigation drawer, video modal triggers, sticky header behavior, quantity incrementers, and image gallery switching.
   - Livewire 3 components for reactive, seamless cart updates (fly-out drawer, live badge count) without page reloads.
2. **Backend & Admin Architecture:**
   - Dedicated Filament 5 Admin Panel at `/admin` with separate administrative authentication, role permissions, and custom form/table resources.
   - Robust service layer (`CartService`, `OrderService`, `PaymentService`, `InventoryService`) to encapsulate business logic away from controllers and Filament hooks.
3. **Database Architecture:**
   - MySQL 8.x with strict schema constraints, indexed foreign keys, JSON columns for flexible attribute storage (e.g. recipe ingredients, nutritional tables), and atomic transactions during checkout.

---

## 3. Core Modules & Functional Specification

### 3.1 Homepage System
The homepage must follow the strict section sequence defined in the project specification:
1. **Configurable Announcement Bar:** Managed via settings (text, link, background color, active toggle).
2. **Sticky Responsive Header:** Dynamic logo, primary navigation links (Home, Products, Recipes, Videos, About Us, Contact), search toggle, customer profile link, and dynamic cart icon with live badge counter.
3. **Hero Banner System (Art-Directed):**
   - Separate image uploads for desktop (16:9 or 21:9 landscape) and mobile (4:5 or 1:1 portrait).
   - Prevents awkward cropping, focal point shifts, and mobile distortion.
   - Editable heading, subtitle, primary CTA, secondary CTA, and active display schedule.
4. **Quick Products Section (Single Product Focus):**
   - High-end spotlight layout designed specifically for one featured product so the page never looks sparse.
   - High-resolution packaging photography, organic/benefit badges, price with strikethrough comparison, star rating/reviews, variant selector (pack sizes e.g., 500g, 1kg), quantity selector, **Add to Cart**, **Buy Now** (instant redirect to checkout), and a **View Product Details** link.
   - Underlying data fetched dynamically from `products` table.
5. **Video Showcase (4+ Carousel):**
   - Touch/swipe horizontal slider with thumbnails, duration badges, titles, and brief descriptions.
   - Modal-based video player supporting YouTube, Vimeo, and MP4 uploads without autoplay audio.
   - Filament management for video ordering, thumbnails, and embed URLs.
6. **Recipes Showcase:**
   - Curated cards highlighting healthy ways to consume Health Mix (e.g., smoothies, porridge, healthy energy bites, shakes).
   - Preparation time, cooking time, serving count, and difficulty level.
   - Links to comprehensive recipe detail pages and related product purchase actions.
7. **Comprehensive Footer:**
   - Brand description, quick links, category links, social icons, newsletter subscription form, secure payment badges, and dedicated policy links (Privacy, Terms, Shipping, Returns/Refunds, FAQ).

### 3.2 Product Catalogue & Detail Experience
* **Products Listing (`/products`):**
  - Grid view supporting one or many products with search, sorting (price low-high, high-low, newest), stock status, and quick-add actions.
* **Product Details (`/products/{slug}`):**
  - Interactive multi-image gallery with thumbnail selector and zoom capability.
  - Clear pricing, discount percentage badge, availability indicator ("In Stock", "Only X left").
  - Rich nutritional table, ingredient breakdown, brewing/preparation steps, and FAQ accordions.
  - JSON-LD structured product data (`schema.org/Product`) for Google rich snippets.

### 3.3 Cart & Checkout Engine
* **Cart (`/cart` and Slide-over Drawer):**
  - Guest cart persisted via signed session cookies; logged-in cart persisted in `cart_items` table.
  - Seamless merging of guest cart upon customer login or registration.
  - Strict server-side recalculation of unit prices, discounts, subtotal, and stock validation on every quantity change.
* **Checkout (`/checkout`):**
  - Streamlined, mobile-first one-page or two-step checkout.
  - Guest checkout option with automatic account creation checkbox.
  - Address auto-fill for logged-in customers.
  - Promo code / coupon validation with instantaneous calculation.
  - Secure payment selection (Cash on Delivery + Online Gateway integration).
  - Database row locking (`lockForUpdate()`) and atomic transactions during order placement to prevent negative inventory and race conditions.
  - Idempotency key protection to prevent duplicate charges or orders on double-clicks.

### 3.4 Customer Account & Order History
* **Customer Portal (`/account/*`):**
  - Authentication (Registration, Login, Password Reset, Email Verification).
  - Profile editing, password change, default billing and shipping address book.
  - Order history with status timelines (Pending -> Confirmed -> Processing -> Shipped -> Delivered).
  - Individual printable invoice and order detail view with shipment tracking number and courier link.

### 3.5 Filament 5 Admin Panel
A unified, role-based administration dashboard at `/admin`:
1. **Dashboard:** Real-time metrics (Today's Sales, Open Orders, Low Stock Alerts, Total Customers).
2. **Catalog Management:** Products, Variants, Categories, Media Gallery.
3. **Marketing & Content:** Hero Banners, Videos, Recipes, Recipe Categories, Customer Reviews.
4. **Order Fulfillment:** Searchable order table with filters, status transition buttons, tracking info inputs, and order notes.
5. **Promotions:** Discount codes (fixed or percentage, usage limits, expiration dates, minimum cart value).
6. **Site Configuration:** Brand settings (logo, favicon), contact information, social links, announcement bar, shipping rules, tax parameters, and payment keys.

---

## 4. Key Business Decisions & Input Required

Before full production deployment, the following business specifics must be confirmed:

| Decision Item | Proposed Default | Alternative Options |
|---|---|---|
| **Primary Currency** | INR (`₹`) | USD (`$`), AED (`AED`), EUR (`€`) |
| **Online Payment Gateway** | Cash on Delivery (COD) + Razorpay | Stripe, PhonePe, PayU |
| **Shipping Fee Policy** | Free shipping above ₹499; Flat ₹50 below | Flat rate per order, or weight-based |
| **Tax / GST Requirements** | Prices inclusive of 5% / 12% GST | Tax added at checkout |
| **Product Specifications** | Health Mix 500g & 1kg packs; Organic Millets, Nuts, Seeds | Client to provide official ingredient & nutrition list |
| **Order Notifications** | Standard Laravel transactional email (SMTP / Postmark / Mailgun) | WhatsApp notifications (Twilio / Interakt) |

---

## 5. Security, Performance & Quality Assurance Plan

1. **Security Standards:**
   - CSRF protection on all forms.
   - Strict Content Security Policy (CSP) headers and input sanitization to eliminate XSS.
   - Encrypted customer passwords (Bcrypt / Argon2id).
   - Strict authorization policies ensuring customers can only access their own orders and addresses.
   - Payment webhooks verified using HMAC signature validation.
2. **Performance Optimization:**
   - Responsive images with `srcset` and modern WebP formatting.
   - Native lazy-loading (`loading="lazy"`) on below-the-fold media.
   - Route and config caching in production (`php artisan optimize`).
   - Tailwind CSS v4 purged build producing minimal CSS bundles (< 30KB).
3. **Automated Testing Suite:**
   - Feature tests covering cart calculation, discount application, checkout transaction rollback, and order status transitions.
   - Unit tests covering pricing algorithms and stock availability checks.
