# PTO Stores — Laravel Ecommerce Platform

A production-grade, full-featured ecommerce platform built with Laravel 12, PHP 8.3+, and a custom Navy/White CSS design system.

---

## Stack
- **Backend:** Laravel 12 · PHP 8.3+
- **Database:** MySQL
- **Frontend:** Blade + Vanilla CSS (Navy Design System)
- **Payments:** Paystack (primary) · Flutterwave (optional)
- **Auth:** Laravel Sanctum

---

## Quick Start

```bash
# 1. Clone and install
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Database
php artisan migrate
php artisan db:seed

# 4. Storage link
php artisan storage:link

# 5. Serve
php artisan serve
```

**Default admin:** `admin@ptostores.com` / `password`

---

## Architecture

```
app/
├── Actions/          — Single-purpose action classes
├── Events/           — Domain events (OrderPlaced, PaymentVerified)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/    — Admin panel controllers
│   │   ├── Auth/     — Login, Register
│   │   ├── Customer/ — Account dashboard controllers
│   │   └── Store/    — Public store controllers
│   ├── Middleware/   — AdminMiddleware, EnsureCartNotEmpty
│   └── Requests/     — Validated Form Requests
├── Jobs/             — Queued email jobs
├── Listeners/        — Event listeners
├── Models/           — Eloquent models (12)
├── Notifications/    — Order/shipping notifications
├── Policies/         — Authorization policies
├── Repositories/     — Data access layer (interface + impl)
└── Services/         — Business logic layer
    └── Gateways/     — Payment gateway adapters
```

---

## Design System
All CSS is vanilla, living in `public/assets/css/`:
- `variables.css` — CSS custom properties (single source of truth)
- `main.css`      — Aggregator @imports
- `navbar.css`    — Sticky navy navbar
- `product.css`   — Cards, hero, filters, detail page
- `cart.css`      — Cart table and summary
- `checkout.css`  — Checkout flow and order confirmation
- `admin.css`     — Admin sidebar and layout
- `dashboard.css` — Customer account area
- `responsive.css`— All media queries

**Primary colour:** `#0B1F3A` (Navy)

---

## Routes

| Area      | Prefix          | Middleware        |
|-----------|-----------------|-------------------|
| Store     | `/`             | —                 |
| Auth      | `/login`        | `guest`           |
| Customer  | `/account`      | `auth`            |
| Admin     | `/admin`        | `auth`, `admin`   |
| Webhook   | `/webhooks/...` | (no CSRF)         |

---

## Key Features

- ✅ Full product catalogue with categories, search & filters
- ✅ Cart (DB-backed, per user)
- ✅ Checkout → Paystack payment flow
- ✅ Coupon / discount system
- ✅ Order management & status tracking
- ✅ Customer dashboard (orders, wishlist, addresses)
- ✅ Admin dashboard (stats, CRUD, status updates)
- ✅ Event-driven notifications (email via queued jobs)
- ✅ Repository + Service + Action pattern
- ✅ Role-based access (admin / customer)
- ✅ Fully responsive mobile-first design

---

## Payments — Paystack

1. Add keys to `.env`:
   ```
   PAYSTACK_PUBLIC_KEY=pk_live_...
   PAYSTACK_SECRET_KEY=sk_live_...
   ```
2. Set webhook URL in Paystack dashboard: `https://yourdomain.com/webhooks/paystack`

---

## Queue

Set `QUEUE_CONNECTION=database` and run:
```bash
php artisan queue:table
php artisan migrate
php artisan queue:work
```

---

## Deployment Checklist

- [ ] `APP_ENV=production`, `APP_DEBUG=false`
- [ ] `php artisan config:cache && php artisan route:cache`
- [ ] `php artisan storage:link`
- [ ] Supervisor for queue worker
- [ ] HTTPS + CSRF trusted proxies
- [ ] Paystack webhook configured
