# Lumina E-Commerce

Lumina is a premium e-commerce platform built with Laravel, Vue 3, and Inertia.js. It features a modern storefront, an advanced admin dashboard, international payment processing via Stripe, and a fully functional Coupon system.

## 🚀 Setup Instructions

1. **Clone the repository:**
   ```bash
   git clone <your-repository-url>
   cd <project-folder>
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update the `.env` file with your database credentials. Make sure to add Stripe API keys if testing Stripe:
   ```env
   STRIPE_KEY=your_stripe_public_key
   STRIPE_SECRET=your_stripe_secret_key
   ```

4. **Run Migrations & Seed the database:**
   ```bash
   php artisan migrate:fresh --seed
   ```
   *The database will be seeded with an admin user (`admin@shopease.test` / `password`), sample products, and test coupons.*

5. **Start the development server:**
   ```bash
   php artisan serve
   npm run dev
   ```

---

## 🎨 UI & UX Improvements

### Storefront Redesign ("Lumina" Theme)
- **Glassmorphism & Aesthetics:** Completely redesigned with a premium Emerald/Teal brand color palette. Dropped standard solid colors for translucent overlays and modern soft gradients.
- **Product Cards:** Replaced standard product grids with ultra-premium, minimalist product cards. The cards feature dynamic zoom-on-hover effects, subtle shadows, and a clean typography hierarchy.
- **Authentication Pages:** Overhauled the Login and Register pages with beautiful split-screen layouts, dynamic background images, and a highly polished form design.
- **Cart & Checkout:** Checkout UI styled consistently with the brand, featuring real-time calculation, side-by-side order summary, and clear payment method selectors.

### Admin Panel Redesign
- **Premium Welcome Dashboard:** Added an aesthetic, gradient-rich welcome header to the dashboard (`Index.vue`) to greet the admin with personalized messaging.
- **Visual Hierarchy & Colors:** Modified the base UI to use the new Teal color variables, replacing the generic indigo of the classroom template.
- **Invoice Design Update:** The order view and printable invoices have been updated to explicitly display **Coupon Discounts**, ensuring customers and admins can easily audit final totals.

---

## 💳 Stripe Payment Gateway Integration

Stripe has been fully integrated for international payments, allowing customers to seamlessly choose between Cash on Delivery, SSLCommerz, and Stripe at checkout.

- **Checkout Flow:** Handled within `StripePaymentService.php`.
- **Validation:** Stripe sessions track the order ID and securely redirect customers via callbacks (`StripeCallbackController.php`) to confirm payments.
- **Test Card Details:**
  You can test the Stripe integration in development using the official Stripe Test Cards. 
  - **Card Number:** `4242 4242 4242 4242`
  - **MM/YY:** Any future date (e.g. `12/28`)
  - **CVC:** Any 3 digits (e.g. `123`)

---

## 🎟️ Coupon System

A complete end-to-end discount system has been implemented.

### Coupon Schema
The database uses a `coupons` table with the following key fields:
- `code` (string, unique): The promo code entered by users (e.g., "SAVE20").
- `type` (enum): E.g., `flat` (Taka amount) or `percentage` (%).
- `value` (decimal): The discount amount.
- `min_order_amount` (decimal, nullable): Minimum cart subtotal required to use the coupon.
- `usage_limit` (integer, nullable): Max number of times the coupon can be globally used.
- `used_count` (integer): Tracks redemptions.
- `valid_from` & `valid_until` (timestamp, nullable): Timebound validity dates.
- `is_active` (boolean): Easy toggle to turn off a coupon.

### Features
- **Admin Side:** Full CRUD system for Admins to create, edit, disable, or delete coupons via the Admin Panel.
- **Storefront Application:** Users can apply or remove coupons from the Cart page (`Cart.vue`).
- **Validation:** Live validation checks if the coupon is expired, inactive, or if the user's cart meets the `min_order_amount`.
- **Order Total Impact:** The discount is applied against the cart subtotal, saved securely to the `orders` table (`discount_amount` column), and rendered properly in both the checkout UI and the final Admin invoice.

---

## 🛠️ Additional Features / Tech Notes

- **Vue 3 + Inertia JS:** Entirely powered by a modern SPA stack for instant, seamless page transitions.
- **SSR Fallback Handling:** Resolved complex build configuration issues with `@inertiajs/vite` ensuring a robust and crash-free dev environment.
- **Robust Error Handling:** Admin & frontend controllers are heavily fortified with transaction-safe (`DB::transaction`) code for operations like checkout logic to prevent race conditions or partial fulfillment failures.

### 🐞 Recent Bug Fixes
- **Wayfinder Route Collision Fix:** Fixed an issue where `shop.checkout.store.url()` crashed the checkout page due to route name collisions between the GET and POST checkout routes. Handled by using direct string paths in `Checkout.vue`.
- **Inertia Layout Resolution Fix:** Fixed a blank page issue on the Customer Dashboard's `Profile` and `Security` settings by removing invalid `layout` object configurations from `defineOptions()`, allowing the default `app.ts` layout resolution to correctly nest `SettingsLayout` inside `CustomerDashboardLayout`.
- **Wayfinder `.form()` Deprecation Fix:** Replaced all outdated `.form()` function calls on Wayfinder route objects across auth, settings, and two-factor components (e.g., `Login.vue`, `Register.vue`) with the corrected callable function implementation `()` to prevent Vue rendering crashes and blank pages.
- **Lucide Icon Typescript Fix:** Added `@ts-ignore` for missing types on specific Lucide Vue icons (`Eye`, `Check`, `ScanLine` etc.) to ensure a clean build process without compiler errors.

