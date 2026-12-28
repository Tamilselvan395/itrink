# Health Mix E-commerce — Site Architecture & Sitemap

This document outlines the complete URL structure, route definitions, HTTP methods, middleware guards, and navigation hierarchy for the Health Mix website.

---

## 1. Visual Navigation Hierarchy

```mermaid
graph TD
    Home["Homepage (/)"]
    
    %% Storefront Navigation
    Home --> Products["Our Products (/products)"]
    Home --> ProductDetail["Product Detail (/products/{slug})"]
    Home --> Recipes["Healthy Recipes (/recipes)"]
    Home --> RecipeDetail["Recipe Detail (/recipes/{slug})"]
    Home --> Videos["Video Showcase (/videos)"]
    Home --> About["About Us (/about-us)"]
    Home --> Contact["Contact Us (/contact)"]
    
    %% Commerce Flow
    Home --> Cart["Shopping Cart (/cart)"]
    Products --> Cart
    ProductDetail --> Cart
    Cart --> Checkout["Checkout (/checkout)"]
    Checkout --> OrderSuccess["Order Confirmation (/order-confirmation/{order_number})"]
    
    %% Customer Portal
    Home --> Account["Customer Account (/account)"]
    Account --> Login["Login (/account/login)"]
    Account --> Register["Register (/account/register)"]
    Account --> Dashboard["Dashboard (/account/dashboard)"]
    Dashboard --> Orders["Order History (/account/orders)"]
    Orders --> OrderDetail["Order Details (/account/orders/{order_number})"]
    Dashboard --> Addresses["Saved Addresses (/account/addresses)"]
    Dashboard --> Profile["Profile Settings (/account/profile)"]
    
    %% Footer & Policies
    Home --> Policies["Legal & Information"]
    Policies --> Privacy["Privacy Policy (/privacy-policy)"]
    Policies --> Terms["Terms & Conditions (/terms-and-conditions)"]
    Policies --> Shipping["Shipping Policy (/shipping-policy)"]
    Policies --> Returns["Refund & Returns (/returns-refund-policy)"]
    Policies --> FAQ["FAQ (/faqs)"]
    
    %% Administration
    Admin["Filament Admin (/admin)"]
    Admin --> AdminProducts["Catalog (Products & Variants)"]
    Admin --> AdminMarketing["Banners & Videos"]
    Admin --> AdminRecipes["Recipes & Categories"]
    Admin --> AdminOrders["Orders & Fulfillment"]
    Admin --> AdminCustomers["Customer Accounts"]
    Admin --> AdminDiscounts["Coupons & Discounts"]
    Admin --> AdminSettings["Site, Shipping & Payment Settings"]
```

---

## 2. Storefront Public Routes

| URL Pattern | Method | Route Name | Controller / Action | Middleware | Description |
|---|---|---|---|---|---|
| `/` | `GET` | `home` | `HomeController@index` | `web` | Main landing page featuring header, hero banner, single product spotlight, video slider, recipe cards, and footer. |
| `/products` | `GET` | `products.index` | `ProductController@index` | `web` | Dedicated catalog listing page with search, filters, and sorting. |
| `/products/{slug}` | `GET` | `products.show` | `ProductController@show` | `web` | Rich product details page with image gallery, nutritional info, ingredients, variant selectors, reviews, and add to cart. |
| `/recipes` | `GET` | `recipes.index` | `RecipeController@index` | `web` | Recipe collection page with category filters and search. |
| `/recipes/{slug}` | `GET` | `recipes.show` | `RecipeController@show` | `web` | Detailed recipe page with prep/cook time, ingredients list, cooking steps, and related product links. |
| `/videos` | `GET` | `videos.index` | `VideoController@index` | `web` | Dedicated video gallery page with embed playback and recipe/preparation guides. |
| `/about-us` | `GET` | `about` | `PageController@about` | `web` | Brand story, nutritional philosophy, organic sourcing, and quality certifications. |
| `/contact` | `GET` | `contact.index` | `ContactController@index` | `web` | Contact information, map/location, business hours, and inquiry form. |
| `/contact` | `POST` | `contact.store` | `ContactController@store` | `web`, `throttle:5,1` | Submit customer contact inquiry with anti-spam / CSRF checks. |

---

## 3. Shopping Cart & Checkout Routes

| URL Pattern | Method | Route Name | Controller / Action | Middleware | Description |
|---|---|---|---|---|---|
| `/cart` | `GET` | `cart.index` | `CartController@index` | `web` | Full shopping cart page with items, quantities, subtotal, and promo code entry. |
| `/cart/add` | `POST` | `cart.add` | `CartController@add` | `web` | Add a product/variant to the cart (returns JSON or redirects). |
| `/cart/update` | `PATCH` | `cart.update` | `CartController@update` | `web` | Update item quantity with server-side stock validation. |
| `/cart/remove/{id}` | `DELETE` | `cart.remove` | `CartController@remove` | `web` | Remove line item from cart. |
| `/cart/coupon` | `POST` | `cart.applyCoupon` | `CartController@applyCoupon` | `web` | Apply promotional coupon to cart subtotal. |
| `/cart/coupon` | `DELETE` | `cart.removeCoupon` | `CartController@removeCoupon` | `web` | Remove applied promotional coupon. |
| `/checkout` | `GET` | `checkout.index` | `CheckoutController@index` | `web` | Secure checkout page with customer details, address form, shipping method, and payment choice. |
| `/checkout` | `POST` | `checkout.store` | `CheckoutController@store` | `web`, `throttle:10,1` | Process order creation, stock lock, and redirect to payment gateway or success page. |
| `/checkout/payment/callback` | `POST` | `checkout.paymentCallback` | `PaymentController@callback` | `web` | Verify payment gateway signature/token and update order status. |
| `/checkout/webhook/{gateway}` | `POST` | `checkout.webhook` | `PaymentController@webhook` | *(none / verified HMAC)* | Asynchronous webhook for gateway status updates (e.g. Razorpay / Stripe). |
| `/order-confirmation/{order_number}` | `GET` | `order.confirmation` | `OrderController@confirmation` | `web`, `signed` | Order receipt page displaying order summary, delivery details, and status. |

---

## 4. Customer Portal Routes

| URL Pattern | Method | Route Name | Controller / Action | Middleware | Description |
|---|---|---|---|---|---|
| `/account/login` | `GET` | `login` | `CustomerAuthController@showLogin` | `web`, `guest` | Customer login screen. |
| `/account/login` | `POST` | `login.submit` | `CustomerAuthController@login` | `web`, `guest`, `throttle:5,1` | Process authentication attempt. |
| `/account/register` | `GET` | `register` | `CustomerAuthController@showRegister` | `web`, `guest` | New customer registration screen. |
| `/account/register` | `POST` | `register.submit` | `CustomerAuthController@register` | `web`, `guest` | Handle registration and create customer record. |
| `/account/forgot-password` | `GET` | `password.request` | `CustomerAuthController@showForgot` | `web`, `guest` | Request password reset link. |
| `/account/forgot-password` | `POST` | `password.email` | `CustomerAuthController@sendReset` | `web`, `guest`, `throttle:3,1` | Send reset link email. |
| `/account/reset-password/{token}` | `GET` | `password.reset` | `CustomerAuthController@showReset` | `web`, `guest` | Reset password form. |
| `/account/reset-password` | `POST` | `password.update` | `CustomerAuthController@updatePassword` | `web`, `guest` | Update customer password. |
| `/account/logout` | `POST` | `logout` | `CustomerAuthController@logout` | `web`, `auth` | Customer session logout. |
| `/account/dashboard` | `GET` | `account.dashboard` | `CustomerAccountController@dashboard` | `web`, `auth` | Customer overview: recent orders and profile snapshot. |
| `/account/orders` | `GET` | `account.orders` | `CustomerAccountController@orders` | `web`, `auth` | Complete order history list with status badges. |
| `/account/orders/{order_number}` | `GET` | `account.orders.show` | `CustomerAccountController@showOrder` | `web`, `auth` | Detailed order receipt, shipment tracking, and invoice download. |
| `/account/addresses` | `GET` | `account.addresses` | `CustomerAddressController@index` | `web`, `auth` | Manage saved shipping and billing addresses. |
| `/account/addresses` | `POST` | `account.addresses.store` | `CustomerAddressController@store` | `web`, `auth` | Save a new delivery address. |
| `/account/addresses/{id}` | `PUT` | `account.addresses.update` | `CustomerAddressController@update` | `web`, `auth` | Update existing address. |
| `/account/addresses/{id}` | `DELETE` | `account.addresses.destroy` | `CustomerAddressController@destroy` | `web`, `auth` | Delete saved address. |
| `/account/profile` | `GET` | `account.profile` | `CustomerAccountController@profile` | `web`, `auth` | Edit name, email, phone number, and change password. |
| `/account/profile` | `PUT` | `account.profile.update` | `CustomerAccountController@updateProfile` | `web`, `auth` | Save updated profile information. |

---

## 5. Policy & Information Routes

| URL Pattern | Method | Route Name | Controller / Action | Middleware | Description |
|---|---|---|---|---|---|
| `/privacy-policy` | `GET` | `policy.privacy` | `PageController@privacy` | `web` | User privacy policy and cookie notice. |
| `/terms-and-conditions` | `GET` | `policy.terms` | `PageController@terms` | `web` | Terms of service and sales conditions. |
| `/shipping-policy` | `GET` | `policy.shipping` | `PageController@shipping` | `web` | Delivery timelines, charges, and courier partners. |
| `/returns-refund-policy` | `GET` | `policy.returns` | `PageController@returns` | `web` | Return eligibility, refund procedures, and cancellation rules. |
| `/faqs` | `GET` | `faqs` | `PageController@faqs` | `web` | Frequently asked questions regarding product usage, storage, and orders. |

---

## 6. Filament Admin Routes (`/admin`)

Managed automatically via the Filament Panel Provider at `/admin`:

- `/admin/login` — Administrator authentication.
- `/admin` — High-level dashboard with e-commerce KPIs.
- `/admin/products` — Product resource (CRUD, variant management, rich media, stock, pricing).
- `/admin/hero-banners` — Hero banner management (desktop/mobile images, headings, CTA links, display order).
- `/admin/videos` — Video showcase resource (video URL/upload, custom thumbnail, title, order).
- `/admin/recipes` — Recipe resource (ingredients, steps, preparation times, nutrition tags).
- `/admin/recipe-categories` — Recipe categories management.
- `/admin/orders` — Orders management (status transition actions, shipment tracking numbers, customer details, invoices).
- `/admin/customers` — Registered customers list and their lifetime order histories.
- `/admin/discounts` — Promotional discount coupons and usage limits.
- `/admin/contact-enquiries` — Inbound contact requests and response management.
- `/admin/settings` — Comprehensive site configuration (branding, social links, footer, shipping tiers, payment keys).

---

## 7. Search Engine Feeds & Utility Endpoints

- `/sitemap.xml` — Dynamically generated XML sitemap indexing all active products, recipes, and static pages.
- `/robots.txt` — Standard crawler directives allowing search engines to index public pages while disallowing `/admin`, `/account`, `/cart`, and `/checkout`.
