# WhatsApp Order Management Tool

A subscription-based Laravel SaaS for Facebook, Instagram, TikTok, and WhatsApp sellers who receive orders on WhatsApp and need a proper back-office system for products, customers, orders, invoices, delivery tracking, COD handling, reports, and WhatsApp messaging.

The project was built in two layers:

1. MVP:
   Login, dashboard, business profile, categories, products, customers, orders, invoices, click-to-send WhatsApp, couriers, reports, staff, plans, subscriptions, and settings.
2. SaaS expansion:
   Multi-business platform structure, super admin tools, official WhatsApp Cloud API foundation, inbox, automation rules, inventory flows, subscription payments, activity logs, and export-ready reports.

## Core Features

### MVP

- Authentication with roles: `Super Admin`, `Business Admin`, `Sales Staff`, `Packing Staff`, `Viewer`
- Business profile and business settings
- Bootstrap 5 responsive admin dashboard
- Category CRUD
- Product CRUD with stock and low-stock alerts
- Customer CRUD with order history and lifetime value
- Order creation with multiple line items
- Auto-generated order numbers like `ORD-000001`
- Stock deduction on confirmed workflow states
- Stock restoration on cancelled and returned orders
- Order status history
- Payment recording and payment summary updates
- Invoice print view and PDF download
- WhatsApp click-to-send using `wa.me`
- WhatsApp template management with variable replacement
- Courier management with tracking link generation
- Sales, product, customer, order, city, courier, profit, and stock reports
- Manual subscription plans and subscription limits
- Staff management

### SaaS / Advanced Layer

- Super admin dashboard
- Platform business management
- Manual subscription payment approval flow
- Official WhatsApp Cloud API service class and queue job structure
- WhatsApp webhook verify and receive endpoints
- Incoming WhatsApp inbox
- Automation rules for order events
- Supplier management
- Purchase stock entries
- Stock adjustments and stock movement logging
- Customer tags
- Activity logs and login history

## Technology Stack

- PHP `8.2`
- Laravel `12`
- Blade
- Bootstrap 5
- MySQL / MariaDB ready configuration
- SQLite used locally for the verified seed/test run in this workspace
- Chart.js
- Font Awesome
- DomPDF via `barryvdh/laravel-dompdf`
- Laravel queues
- Laravel scheduler/webhook-ready structure

## Demo Credentials

### Primary Admin

- Email: `admin@example.com`
- Password: `password`
- Role: `Super Admin`

### Additional Seeded Users

- `owner@example.com` / `password` (`Business Admin`)
- `sales@example.com` / `password` (`Sales Staff`)
- `packing@example.com` / `password` (`Packing Staff`)
- `viewer@example.com` / `password` (`Viewer`)

## Installation

### Recommended Commands

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

### Production Deployment Notes

Server-specific secrets in `.env` are intentionally not tracked by Git. For a production-safe checklist covering `APP_URL`, `APP_KEY`, `APP_ENV`, `APP_DEBUG`, database credentials, and post-deploy Artisan commands, see [docs/PRODUCTION_DEPLOYMENT.md](/D:/Business/Whatsapp%20Business%20Seller/docs/PRODUCTION_DEPLOYMENT.md).

### Windows Copy Command

```powershell
copy .env.example .env
```

### Optional Frontend Commands

The current UI loads Bootstrap/Chart.js from CDN and uses local files in `public/assets`, so `npm` is not required to use the app as shipped.

If you want to extend the default Laravel frontend pipeline:

```bash
npm install
npm run dev
```

## Database Setup

### Local Verified Setup

The workspace was validated with SQLite using:

- `DB_CONNECTION=sqlite`
- `database/database.sqlite`

### MySQL / MariaDB Setup

`.env.example` is prepared for MySQL. Update these values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=whatsapp_order_management
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate --seed
```

### SQL Import Option

If you prefer phpMyAdmin or direct SQL import, use:

- [database.sql](/D:/Business/Whatsapp%20Business%20Seller/database/database.sql)

After importing `database/database.sql`, run:

```bash
php artisan db:seed
php artisan storage:link
```

Do not run `php artisan migrate --seed` immediately after importing `database.sql`, because the schema is already created by the SQL file.

## What Gets Seeded

- 3 plans: `Basic`, `Standard`, `Premium`
- 1 demo business
- Super admin and demo staff users
- Demo categories, products, customers, couriers
- Demo WhatsApp templates
- Demo orders and payments
- Demo automation rule
- Demo supplier, purchase, stock adjustment
- Demo subscription payment
- Demo incoming WhatsApp message

## Default Business Flow

1. Seller logs in.
2. Seller creates or selects a customer.
3. Seller creates an order with multiple products.
4. Stock is deducted when the order enters a confirmed fulfillment state.
5. Invoice is available for print/PDF.
6. Seller clicks “Open WhatsApp” to launch the prefilled customer message.
7. Courier and tracking details are updated.
8. Reports update from order/payment/inventory data.

## How To Create a Product

1. Open `/products`.
2. Click `Add Product`.
3. Select category, enter price, stock, SKU/code, and status.
4. Save.

## How To Create an Order

1. Open `/orders/create`.
2. Select an existing customer or enter a new one.
3. Add one or more products.
4. Enter discount, delivery charges, and payment info.
5. Save the order.
6. Use the order detail page to update status, record payments, print invoice, or open WhatsApp.

## WhatsApp Click-to-Send

The MVP uses `wa.me` links only.

- No unofficial WhatsApp Web automation is used.
- No scraping is used.
- Numbers are normalized for Pakistan formats:
  - `03001234567`
  - `923001234567`
  - `+923001234567`

Message templates support:

- `{customer_name}`
- `{order_number}`
- `{total_amount}`
- `{paid_amount}`
- `{remaining_amount}`
- `{order_status}`
- `{tracking_number}`
- `{business_name}`
- `{business_phone}`

## WhatsApp Cloud API Later Configuration

The advanced structure is already present. For live API sending you still need real Meta credentials:

- `phone_number_id`
- `business_account_id`
- `access_token`
- `webhook_verify_token`
- optional `app_secret`

Relevant areas:

- Settings page: `/settings`
- Service class: [`app/Services/WhatsAppCloudApiService.php`](/D:/Business/Whatsapp%20Business%20Seller/app/Services/WhatsAppCloudApiService.php)
- Queue job: [`app/Jobs/SendWhatsAppCloudMessageJob.php`](/D:/Business/Whatsapp%20Business%20Seller/app/Jobs/SendWhatsAppCloudMessageJob.php)
- Webhook routes:
  - `GET /webhooks/whatsapp`
  - `POST /webhooks/whatsapp`

## Subscription Plans

### Basic

- `Rs. 1500 / month`
- `300 orders / month`
- `100 products`
- `2 users`

### Standard

- `Rs. 3000 / month`
- `1500 orders / month`
- `1000 products`
- `5 users`

### Premium

- `Rs. 6000 / month`
- unlimited orders
- unlimited products
- `15 users`

Subscription limits currently affect:

- order creation
- product creation
- staff creation
- WhatsApp message structure is ready for limit enforcement

## Folder Structure

### Important Directories

- [`app/Http/Controllers`](/D:/Business/Whatsapp%20Business%20Seller/app/Http/Controllers)
- [`app/Http/Requests`](/D:/Business/Whatsapp%20Business%20Seller/app/Http/Requests)
- [`app/Models`](/D:/Business/Whatsapp%20Business%20Seller/app/Models)
- [`app/Services`](/D:/Business/Whatsapp%20Business%20Seller/app/Services)
- [`database/migrations`](/D:/Business/Whatsapp%20Business%20Seller/database/migrations)
- [`database/seeders`](/D:/Business/Whatsapp%20Business%20Seller/database/seeders)
- [`resources/views`](/D:/Business/Whatsapp%20Business%20Seller/resources/views)
- [`routes/web.php`](/D:/Business/Whatsapp%20Business%20Seller/routes/web.php)

### Notable Service Classes

- [`OrderService.php`](/D:/Business/Whatsapp%20Business%20Seller/app/Services/OrderService.php)
- [`StockService.php`](/D:/Business/Whatsapp%20Business%20Seller/app/Services/StockService.php)
- [`SubscriptionService.php`](/D:/Business/Whatsapp%20Business%20Seller/app/Services/SubscriptionService.php)
- [`WhatsAppService.php`](/D:/Business/Whatsapp%20Business%20Seller/app/Services/WhatsAppService.php)
- [`DashboardService.php`](/D:/Business/Whatsapp%20Business%20Seller/app/Services/DashboardService.php)
- [`ReportService.php`](/D:/Business/Whatsapp%20Business%20Seller/app/Services/ReportService.php)

## Tests

Run:

```bash
php artisan test
```

Current checks cover:

- guest redirect/login flow
- seeded super admin dashboard access
- Pakistan WhatsApp number normalization

## Troubleshooting

### `storage` images not showing

Run:

```bash
php artisan storage:link
```

### database connection issues

Check `.env` values and clear config:

```bash
php artisan config:clear
php artisan cache:clear
```

### route/view changes not appearing

Run:

```bash
php artisan optimize:clear
```

### queue-based WhatsApp Cloud API messages not sending

Use a worker:

```bash
php artisan queue:work
```

### invalid WhatsApp API webhook verification

Make sure the token in Meta matches `webhook_verify_token` stored in settings.

## Completed Features

- Full Laravel project scaffolded and configured
- Database migrations for MVP and SaaS structures
- Seeders with demo business data
- Admin login credentials and demo roles
- Responsive Bootstrap dashboard
- Product, category, customer, order, courier, staff, settings, template, and report modules
- Invoice view and PDF
- Click-to-send WhatsApp support
- Super admin SaaS management screens
- WhatsApp Cloud API-ready service structure
- Inventory and subscription payment foundations
- Passing automated tests

## Remaining Optional Improvements

- dedicated per-module policies instead of controller-level ownership checks
- richer order edit flow for editing line items after creation
- more granular viewer/packing UI restrictions
- formal notification UI using Laravel database notifications
- production-grade encrypted storage for API tokens
- deeper webhook signature verification and rate limiting
- courier provider-specific service implementations
- more comprehensive feature tests for orders, invoices, and reports

## Notes

- The current workspace was validated with:
  - `php artisan migrate:fresh --seed`
  - `php artisan test`
- The app is production-minded, but you should still set real environment secrets, mail, queue, and database credentials before live deployment.
