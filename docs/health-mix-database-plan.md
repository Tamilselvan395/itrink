# Health Mix E-commerce — Database Schema & Data Modeling Plan

## 1. Overview & Engine Specification

* **Database Engine:** MySQL 8.x (InnoDB).
* **Character Set & Collation:** `utf8mb4` with `utf8mb4_unicode_ci`.
* **Design Principles:**
  - Strict foreign key constraints with sensible cascading rules (`CASCADE` or `RESTRICT`).
  - Money/Currency representation using `DECIMAL(10, 2)` or integer cents to avoid floating-point rounding errors.
  - Snapshotting historical order data (product name, price at time of purchase, shipping address) in order tables so subsequent price or product edits never corrupt historical records.
  - JSON columns for flexible attribute collections (e.g. recipe ingredients, nutritional breakdown, product benefit badges).

---

## 2. Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ CUSTOMER_ADDRESSES : has
    USERS ||--o{ ORDERS : places
    USERS ||--o{ CART_ITEMS : owns
    
    PRODUCTS ||--|{ PRODUCT_VARIANTS : has
    PRODUCTS ||--o{ PRODUCT_IMAGES : displays
    PRODUCTS ||--o{ CART_ITEMS : contained_in
    PRODUCTS ||--o{ ORDER_ITEMS : ordered_in
    
    PRODUCT_VARIANTS ||--o{ CART_ITEMS : specified_in
    PRODUCT_VARIANTS ||--o{ ORDER_ITEMS : specified_in
    
    ORDERS ||--|{ ORDER_ITEMS : contains
    ORDERS ||--|| ORDER_ADDRESSES : shipped_to
    ORDERS }o--o| DISCOUNTS : applies
    
    RECIPE_CATEGORIES ||--o{ RECIPES : categorizes
    RECIPES }o--o{ PRODUCTS : uses_product
    
    BANNERS {
        bigint id PK
        string title
        string desktop_image
        string mobile_image
        int sort_order
    }
    
    VIDEOS {
        bigint id PK
        string title
        string video_source
        string video_url
        int sort_order
    }
    
    SETTINGS {
        bigint id PK
        string key UK
        text value
        string group
    }
```

---

## 3. Detailed Table Specifications

### 3.1 Authentication & Customers

#### `users`
Represents both customers and administrators (differentiated by role).
```sql
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `phone` VARCHAR(30) NULL,
    `email_verified_at` TIMESTAMP NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('customer', 'admin', 'manager') DEFAULT 'customer',
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    INDEX `idx_users_role` (`role`)
);
```

#### `customer_addresses`
Saved addresses for logged-in customers.
```sql
CREATE TABLE `customer_addresses` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `type` ENUM('shipping', 'billing', 'both') DEFAULT 'both',
    `recipient_name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(30) NOT NULL,
    `street_address` VARCHAR(255) NOT NULL,
    `apartment_suite` VARCHAR(255) NULL,
    `city` VARCHAR(100) NOT NULL,
    `state` VARCHAR(100) NOT NULL,
    `postal_code` VARCHAR(20) NOT NULL,
    `country` VARCHAR(100) DEFAULT 'India',
    `is_default` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);
```

---

### 3.2 Catalog & Product Management

#### `products`
The core catalog table. Designed so Health Mix works seamlessly as a single-product showcase today, and as a multi-product store tomorrow.
```sql
CREATE TABLE `products` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `sku` VARCHAR(100) NULL UNIQUE,
    `short_description` TEXT NULL,
    `description` LONGTEXT NULL,
    `benefits` JSON NULL, -- Array of strings e.g. ["100% Organic", "18 Grains"]
    `ingredients` LONGTEXT NULL,
    `nutritional_info` JSON NULL, -- Key-value pairs: calories, protein, carbs, fiber
    `how_to_use` TEXT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `compare_at_price` DECIMAL(10, 2) NULL, -- Original strike-through price
    `stock_quantity` INT NOT NULL DEFAULT 0,
    `track_stock` BOOLEAN DEFAULT TRUE,
    `is_active` BOOLEAN DEFAULT TRUE,
    `is_featured` BOOLEAN DEFAULT FALSE,
    `seo_title` VARCHAR(255) NULL,
    `seo_description` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    INDEX `idx_products_is_active` (`is_active`),
    INDEX `idx_products_is_featured` (`is_featured`)
);
```

#### `product_variants`
Manages pack sizes, weights, or flavor variations (e.g., 250g, 500g Jar, 1kg Family Pack).
```sql
CREATE TABLE `product_variants` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL, -- e.g. "500g Jar", "1kg Pack"
    `sku` VARCHAR(100) NULL UNIQUE,
    `price` DECIMAL(10, 2) NOT NULL,
    `compare_at_price` DECIMAL(10, 2) NULL,
    `stock_quantity` INT NOT NULL DEFAULT 0,
    `is_default` BOOLEAN DEFAULT FALSE,
    `is_active` BOOLEAN DEFAULT TRUE,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
);
```

#### `product_images`
Multiple gallery images with separate art-directed desktop and mobile representations where needed.
```sql
CREATE TABLE `product_images` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `alt_text` VARCHAR(255) NULL,
    `is_primary` BOOLEAN DEFAULT FALSE,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
);
```

---

### 3.3 Homepage Banners & Videos

#### `banners`
Supports art-directed responsive banners managed through Filament.
```sql
CREATE TABLE `banners` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `subtitle` TEXT NULL,
    `desktop_image` VARCHAR(255) NOT NULL,
    `mobile_image` VARCHAR(255) NOT NULL,
    `cta_text` VARCHAR(100) NULL,
    `cta_url` VARCHAR(255) NULL,
    `secondary_cta_text` VARCHAR(100) NULL,
    `secondary_cta_url` VARCHAR(255) NULL,
    `is_active` BOOLEAN DEFAULT TRUE,
    `sort_order` INT DEFAULT 0,
    `starts_at` TIMESTAMP NULL,
    `expires_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    INDEX `idx_banners_is_active` (`is_active`)
);
```

#### `videos`
Manages the homepage video showcase slider.
```sql
CREATE TABLE `videos` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `thumbnail_image` VARCHAR(255) NOT NULL,
    `video_source` ENUM('youtube', 'vimeo', 'upload') DEFAULT 'youtube',
    `video_url` VARCHAR(500) NOT NULL, -- YouTube ID/URL or storage path
    `duration` VARCHAR(20) NULL, -- e.g. "2:30"
    `is_active` BOOLEAN DEFAULT TRUE,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    INDEX `idx_videos_is_active` (`is_active`)
);
```

---

### 3.4 Recipes Showcase

#### `recipe_categories`
```sql
CREATE TABLE `recipe_categories` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
);
```

#### `recipes`
```sql
CREATE TABLE `recipes` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `recipe_category_id` BIGINT UNSIGNED NULL,
    `product_id` BIGINT UNSIGNED NULL, -- Optional link to related product
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `short_description` TEXT NULL,
    `image` VARCHAR(255) NOT NULL,
    `prep_time_minutes` INT DEFAULT 5,
    `cook_time_minutes` INT DEFAULT 10,
    `servings` VARCHAR(50) DEFAULT '2 servings',
    `ingredients` JSON NOT NULL, -- Array of ingredient strings
    `instructions` JSON NOT NULL, -- Array of step strings
    `nutritional_highlights` JSON NULL, -- e.g. {"calories": 240, "protein": "9g"}
    `is_featured` BOOLEAN DEFAULT FALSE,
    `is_published` BOOLEAN DEFAULT TRUE,
    `seo_title` VARCHAR(255) NULL,
    `seo_description` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`recipe_category_id`) REFERENCES `recipe_categories`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL,
    INDEX `idx_recipes_featured` (`is_featured`),
    INDEX `idx_recipes_published` (`is_published`)
);
```

---

### 3.5 Shopping Cart, Orders & Checkout

#### `cart_items`
Persistent cart supporting both guest sessions and logged-in customers.
```sql
CREATE TABLE `cart_items` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `session_id` VARCHAR(100) NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `product_variant_id` BIGINT UNSIGNED NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants`(`id`) ON DELETE CASCADE,
    INDEX `idx_cart_session` (`session_id`),
    INDEX `idx_cart_user` (`user_id`)
);
```

#### `discounts` (Coupons)
```sql
CREATE TABLE `discounts` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `type` ENUM('percentage', 'fixed') DEFAULT 'percentage',
    `value` DECIMAL(10, 2) NOT NULL,
    `min_order_amount` DECIMAL(10, 2) DEFAULT 0,
    `usage_limit` INT NULL,
    `times_used` INT DEFAULT 0,
    `starts_at` TIMESTAMP NULL,
    `expires_at` TIMESTAMP NULL,
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
);
```

#### `orders`
Primary order header record.
```sql
CREATE TABLE `orders` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_number` VARCHAR(32) NOT NULL UNIQUE, -- e.g. "HM-20261026-9041"
    `user_id` BIGINT UNSIGNED NULL, -- Nullable for guest checkout
    `customer_email` VARCHAR(255) NOT NULL,
    `customer_phone` VARCHAR(30) NOT NULL,
    `subtotal` DECIMAL(10, 2) NOT NULL,
    `discount_amount` DECIMAL(10, 2) DEFAULT 0.00,
    `discount_code` VARCHAR(50) NULL,
    `shipping_fee` DECIMAL(10, 2) DEFAULT 0.00,
    `tax_amount` DECIMAL(10, 2) DEFAULT 0.00,
    `total_amount` DECIMAL(10, 2) NOT NULL,
    `currency` VARCHAR(10) DEFAULT 'INR',
    `status` ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded') DEFAULT 'pending',
    `payment_method` ENUM('cod', 'razorpay', 'stripe', 'other') DEFAULT 'cod',
    `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    `payment_transaction_id` VARCHAR(255) NULL,
    `shipping_courier` VARCHAR(100) NULL,
    `tracking_number` VARCHAR(100) NULL,
    `customer_notes` TEXT NULL,
    `admin_notes` TEXT NULL,
    `placed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_orders_status` (`status`),
    INDEX `idx_orders_payment_status` (`payment_status`),
    INDEX `idx_orders_placed_at` (`placed_at`)
);
```

#### `order_items`
Individual line items preserved with historic pricing snapshots.
```sql
CREATE TABLE `order_items` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NULL,
    `product_variant_id` BIGINT UNSIGNED NULL,
    `product_name` VARCHAR(255) NOT NULL,
    `variant_name` VARCHAR(100) NULL,
    `unit_price` DECIMAL(10, 2) NOT NULL,
    `quantity` INT UNSIGNED NOT NULL,
    `subtotal` DECIMAL(10, 2) NOT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL
);
```

#### `order_addresses`
Immutable snapshot of shipping and billing addresses at the moment of order placement.
```sql
CREATE TABLE `order_addresses` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `recipient_name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(30) NOT NULL,
    `street_address` VARCHAR(255) NOT NULL,
    `apartment_suite` VARCHAR(255) NULL,
    `city` VARCHAR(100) NOT NULL,
    `state` VARCHAR(100) NOT NULL,
    `postal_code` VARCHAR(20) NOT NULL,
    `country` VARCHAR(100) DEFAULT 'India',
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
);
```

---

### 3.6 Settings & Enquiries

#### `contact_enquiries`
```sql
CREATE TABLE `contact_enquiries` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(30) NULL,
    `subject` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('new', 'read', 'replied') DEFAULT 'new',
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
);
```

#### `settings`
Key-value configuration store for site-wide settings.
```sql
CREATE TABLE `settings` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `group` VARCHAR(50) NOT NULL DEFAULT 'general',
    `key` VARCHAR(100) NOT NULL UNIQUE,
    `value` LONGTEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    INDEX `idx_settings_group` (`group`)
);
```
