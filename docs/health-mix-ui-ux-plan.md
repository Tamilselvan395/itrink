# Health Mix E-commerce — UI/UX Design System & Wireframe Plan

## 1. Executive Design Philosophy

Health Mix represents pure, natural nourishment. The digital experience must communicate **trust, vitality, culinary delight, and organic authenticity**. Rather than looking like a generic dropshipping template, the interface is inspired by high-end wellness and direct-to-farm food brands.

### Inspo MCP Research Insights
Using the Inspo MCP design intelligence server, real-world benchmarks from leading production wellness and artisanal food brands were analyzed:

1. **`alma-food` (Benchmark for Organic Minimalism):**
   - *Key takeaway:* Mossy sage minimalism with soft, organic rounded corners (`rounded-2xl`, `rounded-3xl`) floating over warm cream surfaces rather than harsh stark whites.
2. **`wenatal-com` (Benchmark for Trust & Editorial Authority):**
   - *Key takeaway:* High-contrast editorial serif typography for headings paired with ultra-clean, readable sans-serif body text. Gives an organic food product an authoritative, premium medical/culinary grade reputation.
3. **`grassrootscoop-com` (Benchmark for Food Authenticity & Conversion):**
   - *Key takeaway:* Earthy olive and forest tones with warm ochre highlights. Top announcement ribbons, clean horizontal navigation, and asymmetrical hero composition with generous white space.
4. **`goodeggs-com` (Benchmark for Culinary Storytelling):**
   - *Key takeaway:* Warm culinary tones, spacious card grids, recipe tags (prep time, servings), and clear dietary badges.

---

## 2. Design System Tokens

### 2.1 Color Palette

| Token Name | Hex Code | Tailwind Equivalent / CSS Var | Purpose & Application |
|---|---|---|---|
| **Forest Olive** (Primary Brand) | `#2A4B24` | `emerald-900 / olive-deep` | Primary brand headers, hero text, primary action buttons, active states. |
| **Sage Leaf** (Secondary Brand) | `#5A7854` | `emerald-700 / sage` | Subtitles, pill badges, active tabs, secondary button borders. |
| **Warm Ochre** (Accent) | `#D9822B` | `amber-600 / ochre` | Add to Cart hover, sale badges, rating stars, alert highlights. |
| **Warm Cream Paper** (Surface Background) | `#FBF9F5` | `stone-50 / cream` | Default page background; eliminates clinical stark white eye fatigue. |
| **Card White** (Surface Layer 1) | `#FFFFFF` | `white` | Product cards, modal dialogs, input fields, header background. |
| **Sand Dune** (Surface Layer 2) | `#F2EDE4` | `stone-100 / sand` | Recipe card backgrounds, table row stripes, cart summary card. |
| **Rich Charcoal Ink** (Typography Dark) | `#1F241E` | `stone-900 / ink` | Primary high-contrast body text, product titles, table headers. |
| **Muted Bark** (Typography Muted) | `#6B7266` | `stone-500 / bark` | Secondary descriptions, timestamps, breadcrumbs, input placeholders. |
| **Success Moss** | `#3B7A57` | `emerald-600` | Stock indicators ("In Stock"), coupon applied badges. |

### 2.2 Typography Scale
Configured with modern web fonts ensuring fast loading:
* **Headings (Display Serif):** `Playfair Display` or `Instrument Serif` (or Bunny Font `Fraunces`), weighted 600-700, giving an artisanal, heritage food feel.
* **Body & UI (Humanist Sans):** `Instrument Sans` (bundled via Bunny Fonts in `vite.config.js`), weighted 400 (regular), 500 (medium), 600 (semibold).

| Level | Size (Desktop) | Size (Mobile) | Weight | Line Height | Tracking |
|---|---|---|---|---|---|
| **Display H1** | 52px (`3.25rem`) | 34px (`2.125rem`) | 700 Serif | `1.1` | `-0.02em` |
| **Section H2** | 38px (`2.375rem`) | 28px (`1.75rem`) | 600 Serif | `1.2` | `-0.015em` |
| **Card Title H3**| 24px (`1.5rem`) | 20px (`1.25rem`) | 600 Serif / Sans | `1.3` | `0` |
| **Subheading H4**| 18px (`1.125rem`) | 16px (`1rem`) | 600 Sans | `1.4` | `0` |
| **Body Standard**| 16px (`1rem`) | 15px (`0.938rem`) | 400 Sans | `1.6` | `0` |
| **Small / Meta** | 13px (`0.813rem`) | 12px (`0.75rem`) | 500 Sans | `1.4` | `+0.01em` |

### 2.3 Component Archetypes & Elevation
* **Buttons:**
  - *Primary Button (`.btn-primary`):* Solid `#2A4B24` (Forest Olive) with white text, `rounded-xl`, subtle shadow `shadow-sm`, hover transition to `#1F381B` with gentle upward transform (`-translate-y-0.5`).
  - *Secondary Button (`.btn-secondary`):* Outlined `#5A7854` with subtle cream background fill, `rounded-xl`.
  - *CTA Buy Now (`.btn-accent`):* Warm Ochre `#D9822B` with white text, high urgency.
* **Cards:**
  - Soft rounded corners (`rounded-2xl` to `rounded-3xl`), border `border border-stone-200/60`, background `#FFFFFF` or `#F2EDE4`.
  - Smooth hover elevation: `hover:shadow-lg hover:-translate-y-1 transition-all duration-300`.
* **Form Inputs:**
  - `rounded-xl`, `border-stone-300`, background `white`, focus ring `focus:ring-2 focus:ring-[#2A4B24] focus:border-transparent`.

---

## 3. Homepage Section-by-Section UX Wireframe

### Section A: Top Announcement & Sticky Header
```
+---------------------------------------------------------------------------------------------------------+
| [ANNOUNCEMENT BAR] 🌿 Free Shipping on all orders above ₹499 | Use Code: HEALTH10 for 10% OFF [X]       |
+---------------------------------------------------------------------------------------------------------+
|  [HEALTH MIX LOGO]    Home   Products   Recipes   Videos   About Us   Contact    [🔍]  [👤 Account]  [🛒 (2)] |
+---------------------------------------------------------------------------------------------------------+
```
* **Desktop UX:** Clean inline navigation (`N1 Inline` pattern). On scroll down past 120px, header becomes sticky with a glassmorphism backdrop blur (`backdrop-blur-md bg-white/90 shadow-sm`).
* **Mobile UX:** Mobile drawer toggle (hamburger) on the left, centered logo, cart badge and search icon on the right. Slide-over drawer smoothly displays navigation links, phone number, and social icons.
* **Admin Control:** Announcement text, link, and visibility toggle configurable in Filament settings.

### Section B: Art-Directed Hero Banner
```
+---------------------------------------------------------------------------------------------------------+
|  DESKTOP VIEW (16:9 / 21:9 Widescreen)                                                                   |
|  +--------------------------------------------+-------------------------------------------------------+ |
|  |  [Badge: 100% Natural & Chemical Free]    |                                                       | |
|  |  Nutrient-Dense Daily Fuel                 |                                                       | |
|  |  For The Entire Family                     |   [High-Res Lifestyle Image: Family enjoying health   | |
|  |  Traditional blend of sprouted millets,    |    drink in warm morning sunlight]                    | |
|  |  pulses, and roasted nuts.                 |                                                       | |
|  |                                            |                                                       | |
|  |  [ Shop Our Blend -> ]   [ Discover Recipes ]                                                      | |
|  +--------------------------------------------+-------------------------------------------------------+ |
+---------------------------------------------------------------------------------------------------------+
|  MOBILE VIEW (Art-directed 4:5 Portrait Image stacked above typography)                                  |
|  +---------------------------------------------------------------------------------------------------+ |
|  |  [Mobile-optimized crop showing jar close-up and ingredients without tiny unreadable background]    | |
|  |  Nutrient-Dense Daily Fuel For The Entire Family                                                   | |
|  |  [ Shop Our Blend -> ]                                                                             | |
|  +---------------------------------------------------------------------------------------------------+ |
+---------------------------------------------------------------------------------------------------------+
```
* **Frontend Implementation:** `<picture>` element with `<source media="(min-width: 768px)" srcset="desktop.webp">` and `<source media="(max-width: 767px)" srcset="mobile.webp">`.

### Section C: Quick Products Section (Single Product Focus)
Because Health Mix currently features one hero product, this section avoids a barren grid. Instead, it employs an **Asymmetrical Spotlight Hero Card**:

```
+---------------------------------------------------------------------------------------------------------+
|                                        OUR SIGNATURE BLEND                                              |
|                           Wholesome Nutrition Crafted From Traditional Wisdom                           |
|                                                                                                         |
|  +------------------------------------------+--------------------------------------------------------+  |
|  |                                          |  ⭐ ⭐ ⭐ ⭐ ⭐ (4.9/5 from 320+ Happy Families)         |  |
|  |  [INTERACTIVE PRODUCT GALLERY]           |                                                        |  |
|  |                                          |  Health Mix Traditional Sprouted Powder                |  |
|  |  +------------------------------------+   |  ₹349.00  [₹399.00]  (12% OFF)                         |  |
|  |  |                                    |   |                                                        |  |
|  |  |  [Main High-Res Jar Photo]         |   |  A wholesome blend of 18 sprouted grains, millets,     |  |
|  |  |  [100% Organic Badge Overlay]     |   |  cereals, and dry fruits. No added sugar or colors.    |  |
|  |  |                                    |   |                                                        |  |
|  |  +------------------------------------+   |  Select Pack Size:                                     |  |
|  |  [thumb1] [thumb2] [thumb3] [thumb4]      |  [ (•) 500g Jar - ₹349 ]  [ ( ) 1kg Pack - ₹649 ]       |  |
|  |                                          |                                                        |  |
|  |  Key Highlights:                         |  Quantity:                                             |  |
|  |  ✓ 18 Sprouted Grains & Nuts             |  [- 1 +]    Stock: In Stock (Dispatches in 24 hrs)     |  |
|  |  ✓ Zero White Sugar or Preservatives     |                                                        |  |
|  |  ✓ Rich in Natural Iron & Dietary Fiber  |  [ 🛒 Add to Cart ]       [ ⚡ Buy Now (Instant) ]      |  |
|  |                                          |                                                        |  |
|  |                                          |  [ 🔍 View Full Nutritional Breakdown & Details -> ]   |  |
|  +------------------------------------------+--------------------------------------------------------+  |
+---------------------------------------------------------------------------------------------------------+
```
* **Dynamic Behavior:** Fully driven by the `products` table and related variants. If additional products are added in the future, the component automatically adapts into a 2 or 3-column product grid without template redesign.

### Section D: Video Showcase Section (Horizontal Slider)
```
+---------------------------------------------------------------------------------------------------------+
|                                        SEE HEALTH MIX IN ACTION                                         |
|                             Preparation Guides, Expert Reviews & Customer Stories                       |
|                                                                                                         |
|   < [Previous]                                                                           [Next] >       |
|                                                                                                         |
|   +-------------------+  +-------------------+  +-------------------+  +-------------------+            |
|   | [Video Thumbnail] |  | [Video Thumbnail] |  | [Video Thumbnail] |  | [Video Thumbnail] |            |
|   |    [ ▶ Play ]     |  |    [ ▶ Play ]     |  |    [ ▶ Play ]     |  |    [ ▶ Play ]     |            |
|   | 2:15              |  | 1:45              |  | 3:20              |  | 0:58              |            |
|   +-------------------+  +-------------------+  +-------------------+  +-------------------+            |
|   | How to Prepare    |  | 3 Delicious Daily |  | Pediatrician on   |  | Quick 60-Sec      |            |
|   | 3-Min Morning Mix |  | Breakfast Shakes  |  | Natural Nutrition |  | Healthy Porridge  |            |
|   +-------------------+  +-------------------+  +-------------------+  +-------------------+            |
+---------------------------------------------------------------------------------------------------------+
```
* **UX Specification:** Touch/drag support via Alpine.js. Clicking a card opens a responsive, accessible modal with the embedded player (YouTube/Vimeo/HTML5). Video strictly muted until explicitly played by user.

### Section E: Recipes Section (Healthy Food Ideas)
```
+---------------------------------------------------------------------------------------------------------+
|                                         NOURISHING RECIPES                                              |
|                                Wholesome Ways to Enjoy Your Health Mix                                  |
|                                                                                                         |
|   +-----------------------+  +-----------------------+  +-----------------------+                       |
|   | [Recipe Photo: Bowl]  |  | [Recipe Photo: Glass] |  | [Recipe Photo: Bites] |                       |
|   | [Badge: Breakfast]    |  | [Badge: Pre-Workout]  |  | [Badge: Snack]        |                       |
|   +-----------------------+  +-----------------------+  +-----------------------+                       |
|   | Creamy Almond Porridge|  | Banana Protein Shake  |  | Jaggery Energy Ladoos |                       |
|   | ⏱ 5m prep · 10m cook  |  | ⏱ 3m prep · 0m cook   |  | ⏱ 15m prep · 5m cook  |                       |
|   | 👥 Serves 2           |  | 👥 Serves 1           |  | 👥 Makes 12 balls     |                       |
|   | [ View Recipe -> ]    |  | [ View Recipe -> ]    |  | [ View Recipe -> ]    |                       |
|   +-----------------------+  +-----------------------+  +-----------------------+                       |
|                                                                                                         |
|                                 [ Explore All 24+ Healthy Recipes -> ]                                  |
+---------------------------------------------------------------------------------------------------------+
```

### Section F: Footer Architecture
```
+---------------------------------------------------------------------------------------------------------+
|  HEALTH MIX                        QUICK LINKS       OUR POLICIES          STAY CONNECTED               |
|  Traditional, sprouted goodness    • Home            • Privacy Policy      Subscribe for recipes &      |
|  for modern wholesome living.     • Products        • Terms of Service    exclusive offers:            |
|  100% natural, lab-tested, and     • Recipes         • Shipping Policy     [your@email.com] [Subscribe] |
|  certified quality.                • Videos          • Return & Refund                                  |
|                                    • About Us        • FAQ                 📞 +91 98765 43210           |
|  [FSSAI] [ISO] [100% Organic]      • Contact                               ✉️ care@healthmix.com        |
|                                                                            [Instagram] [YouTube] [FB]   |
+---------------------------------------------------------------------------------------------------------+
|  © 2026 Health Mix. All rights reserved.          |  🔒 256-Bit SSL Encrypted  |  [Visa] [MC] [UPI]     |
+---------------------------------------------------------------------------------------------------------+
```

---

## 4. Product Details Page (`/products/{slug}`) UX Wireframe

```
+---------------------------------------------------------------------------------------------------------+
|  Home / Products / Health Mix Traditional Sprouted Powder                                               |
|                                                                                                         |
|  +-----------------------------------+  +------------------------------------------------------------+  |
|  |                                   |  | Health Mix Traditional Sprouted Health Powder              |  |
|  |  [MAIN PREVIEW IMAGE]             |  | ⭐⭐⭐⭐⭐ 4.9 (320 Customer Reviews)                         |  |
|  |  (Hover zoom active)              |  |                                                            |  |
|  |                                   |  | ₹349.00  <span class="line-through text-stone-400">₹399</span>|  |
|  +-----------------------------------+  |                                                            |  |
|  | [th1] [th2] [th3] [th4] [th5]     |  | Inclusive of all taxes. Free shipping on orders > ₹499.     |  |
|  +-----------------------------------+  |                                                            |  |
|                                         | Pack Size: [ 500g Jar ]  [ 1kg Family Pack (Save 15%) ]     |  |
|  Product Certifications:                | Quantity:  [- 1 +]   Stock: Only 14 jars left in stock!     |  |
|  [🌿 100% Natural] [🛡️ FSSAI Approved]  |                                                            |  |
|  [⚡ No Preservatives] [🌾 18 Grains]  | [ 🛒 ADD TO CART ]        [ ⚡ BUY IT NOW ]                 |  |
|                                         +------------------------------------------------------------+  |
|                                         | 🚚 Free delivery in 2-4 business days                      |  |
|                                         | 🔄 Easy 7-day replacement guarantee                        |  |
|                                         +------------------------------------------------------------+  |
+---------------------------------------------------------------------------------------------------------+
|                                                                                                         |
|  [ACCORDION & TABBED INFORMATION SECTIONS]                                                              |
|                                                                                                         |
|  ▼ 1. Nutritional Value & Lab Facts (Per 100g serving table)                                             |
|  ▼ 2. Ingredients Breakdown (Sprouted Ragi, Green Gram, Wheat, Roasted Bengal Gram, Almonds, Cardamom)  |
|  ▼ 3. How to Prepare (Step 1: Mix 2 spoons in water/milk, Step 2: Boil 3 mins, Step 3: Add Jaggery)     |
|  ▼ 4. Storage & Shelf Life Instructions (Store in cool, dry place; airtight jar)                         |
|  ▼ 5. Verified Customer Reviews & Ratings                                                               |
+---------------------------------------------------------------------------------------------------------+
```

---

## 5. Cart Drawer & Checkout UX

* **Slide-over Cart Drawer (`Livewire` + `Alpine.js`):**
  - Opens instantly upon clicking "Add to Cart" without full-page navigation.
  - Shows line items with product thumbnail, variant size, price, reactive quantity stepper (`+` / `-`), and delete icon.
  - Real-time progress bar: *"Add ₹150 more to unlock FREE Delivery!"*
  - Subtotal and prominent "Proceed to Checkout" button.
* **Streamlined Checkout:**
  - Left column (60%): Contact details, shipping address, delivery method, and payment choice (COD or Online Gateway).
  - Right column (40% sticky): Order summary, item list, discount coupon input with instant validation, shipping cost, taxes, and final total.
