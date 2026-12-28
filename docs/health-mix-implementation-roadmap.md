# Health Mix E-commerce — Implementation Roadmap & Execution Plan

## 1. Overview & Phased Execution Strategy

This roadmap details the sequential steps to implement the Health Mix platform from Phase 1 through Phase 8. Each phase specifies clear tasks, concrete deliverables, acceptance criteria, and rollback safeguards.

---

## 2. Phase-by-Phase Roadmap

### Phase 1 — Audit, Planning & Architecture *(Completed)*
* **Objectives:** Inspect existing codebase, test environment tools (PHP, Composer, Filament, Tailwind, Vite), research design benchmarks via Inspo MCP, and produce formal architectural blueprints.
* **Key Deliverables:**
  - `docs/health-mix-development-plan.md`
  - `docs/health-mix-sitemap.md`
  - `docs/health-mix-ui-ux-plan.md`
  - `docs/health-mix-database-plan.md`
  - `docs/health-mix-implementation-roadmap.md`
* **Gate Check:** User review and plan approval before entering Phase 2.

---

### Phase 2 — Foundation & Administrative Setup
* **Objectives:** Establish the database schema, register Filament 5 admin panel, set up master storefront layouts with Tailwind CSS v4, and configure the base service container.
* **Tasks:**
  1. Confirm MySQL credentials and migrate schema (`users`, `products`, `product_variants`, `product_images`, `banners`, `videos`, `recipes`, `orders`, `cart_items`, `settings`).
  2. Create model classes with casts, relationships, accessors, and query scopes.
  3. Install and configure Filament Admin Panel at `/admin` (`App\Providers\Filament\AdminPanelProvider`).
  4. Build database seeders with realistic single-product data (Health Mix 500g Jar & 1kg Pack, sample recipes, hero banners, and videos).
  5. Build the master storefront Blade layout (`resources/views/layouts/storefront.blade.php`) featuring Google/Bunny font imports, CSRF tokens, meta tags, and Livewire/Alpine bindings.
* **Deliverables:** Working migrations, seeders, accessible `/admin` panel, and storefront master layout.
* **Verification:** `php artisan migrate:fresh --seed` succeeds without errors.

---

### Phase 3 — Homepage & Content Sections
* **Objectives:** Implement the complete homepage following the exact sequence specified in the project requirements.
* **Tasks:**
  1. **Section A (Header):** Top announcement bar, brand logo, desktop inline nav, mobile drawer, search modal, account link, and live cart item count badge.
  2. **Section B (Hero Banner):** Art-directed picture element rendering desktop banner on `md:` breakpoints and mobile banner on smaller devices, with heading, subtitle, and primary/secondary CTAs.
  3. **Section C (Our Product):** Asymmetrical single-product showcase featuring package imagery, trust badges, star ratings, pack size selector, quantity stepper, **Add to Cart**, **Buy Now**, and details link.
  4. **Section D (Video Showcase):** 4-video horizontal swipe slider powered by Alpine.js with custom thumbnails, title/duration badges, and a non-intrusive modal player.
  5. **Section E (Recipes Section):** Curated recipe grid cards with prep/cook duration, serving counts, category tags, and "View Recipe" links.
  6. **Section F (Footer):** Multi-column footer with brand summary, certifications (FSSAI/Organic), navigation links, legal policy links, newsletter form, and copyright.
  7. **Filament Resources:** Create resources for `BannerResource`, `VideoResource`, `RecipeResource`, and `SettingResource`.
* **Deliverables:** Fully interactive, responsive homepage at `/`.
* **Verification:** Tested on desktop (1440px), tablet (768px), and mobile (375px) viewports; banner displays correct respective media without stretching.

---

### Phase 4 — Product Catalogue & Product Details
* **Objectives:** Build the dedicated product listing (`/products`) and the rich product details experience (`/products/{slug}`).
* **Tasks:**
  1. Build `/products` view with search, sorting, and availability indicators.
  2. Build `/products/{slug}` with interactive thumbnail gallery, pricing calculations per selected variant, stock availability messages, and full nutritional/ingredient accordion tabs.
  3. Add JSON-LD schema markup (`schema.org/Product`) for rich search engine results.
  4. Implement `ProductResource` in Filament with repeater for variants, image uploads with preview, rich text editors for ingredients/benefits, and inventory management.
* **Deliverables:** Dynamic product catalog and detail pages.
* **Verification:** Variant selection dynamically updates price and SKU; Add to Cart registers the correct variant.

---

### Phase 5 — Customer Account & Shopping Cart
* **Objectives:** Implement customer authentication, account portal, and the persistent shopping cart.
* **Tasks:**
  1. Implement customer auth routes (Login, Register, Forgot Password, Reset Password) using standard Laravel guards.
  2. Build customer dashboard (`/account/dashboard`), order history list (`/account/orders`), saved address management (`/account/addresses`), and profile settings.
  3. Create `CartService` handling guest session cookies, database storage for logged-in users, and seamless cart merging on login.
  4. Build the slide-over Cart Drawer (Livewire component) and dedicated Cart Page (`/cart`).
  5. Implement server-side stock and price validation on quantity increment/decrement.
* **Deliverables:** Working customer authentication and persistent cart drawer.
* **Verification:** Add items as guest, log in, verify cart items merge correctly without losing selections.

---

### Phase 6 — Checkout & Order Management
* **Objectives:** Build a frictionless, secure checkout flow and full order processing in Filament.
* **Tasks:**
  1. Create checkout controller and view (`/checkout`) with address inputs, delivery calculation, coupon code application, and payment method selection.
  2. Build `OrderService` utilizing database transactions (`DB::transaction`) and row locking to ensure atomic order creation and stock decrements.
  3. Implement Cash on Delivery (COD) order placement flow with instant confirmation.
  4. Stub and configure Online Payment Gateway integration (Razorpay / Stripe) with webhook verification.
  5. Create `OrderResource` in Filament with status transition workflows (Pending -> Confirmed -> Processing -> Shipped -> Delivered), courier and tracking number inputs, customer contact details, and printable invoice views.
  6. Generate order confirmation page (`/order-confirmation/{order_number}`) and trigger transactional order confirmation emails.
* **Deliverables:** End-to-end checkout, automated order emails, and admin order management.
* **Verification:** Complete test order; inspect database to ensure `orders`, `order_items`, and `order_addresses` contain exact snapshot data and inventory is correctly decremented.

---

### Phase 7 — SEO, Performance & Security Hardening
* **Objectives:** Implement search optimization, security protections, performance enhancements, and automated tests.
* **Tasks:**
  1. Dynamic XML Sitemap (`/sitemap.xml`) and `robots.txt`.
  2. Open Graph (OG) social meta tags, Twitter card tags, and canonical URLs on all public pages.
  3. Image optimization: modern WebP conversion, `srcset` responsive sizing, native `loading="lazy"`.
  4. Security audit: Rate limiting on authentication and contact forms (`throttle`), strict CSRF verification, and customer order authorization policies (`OrderPolicy`).
  5. Write automated Feature tests for cart recalculations, coupon discounts, checkout transactions, and inventory locks.
* **Deliverables:** Passing automated test suite and SEO compliance.
* **Verification:** `php artisan test` passes with 100% green status on commerce test cases.

---

### Phase 8 — End-to-End Validation & Handover
* **Objectives:** Validate complete user journeys from first homepage visit to order delivery, verify admin operations, and prepare documentation.
* **Tasks:**
  1. Test Desktop and Mobile user journeys.
  2. Test Single Product and Future Multi-Product layouts.
  3. Test Video modal playback and Recipe browsing.
  4. Test Guest checkout and Registered customer checkout.
  5. Test Admin panel: banner upload, video upload, order status updates, coupon creation, and settings modification.
  6. Final code cleanup adhering to Laravel Pint formatting standards (`php artisan pint`).
* **Deliverables:** Production-ready Health Mix web platform.

---

## 3. Risk Assessment & Mitigation Strategies

| Risk Factor | Probability | Impact | Mitigation Strategy |
|---|---|---|---|
| **Inventory race condition on high-traffic flash sales** | Medium | High | Use `lockForUpdate()` within `DB::transaction()` during checkout; immediately reject requests exceeding stock. |
| **Payment gateway webhook delivery failure** | Low | High | Implement fallback poll/verification on user return callback + idempotent webhook receiver storing transaction IDs. |
| **Mobile image aspect ratio distortion** | Medium | Medium | Art-directed `<picture>` elements with dedicated desktop and mobile file uploads in Filament. |
| **Historical order price corruption upon product edits** | Low | High | Order items and shipping addresses stored as immutable snapshots in dedicated order tables. |
