# Database Schema Proof

This project's schema is implemented through Laravel migrations and verified against the locally migrated database.

## Migration Verification

The following migration groups have been executed successfully:

- `0001_01_01_000000_create_users_table.php`
- `0001_01_01_000001_create_cache_table.php`
- `0001_01_01_000002_create_jobs_table.php`
- `2026_05_08_091152_create_business_and_subscription_tables.php`
- `2026_05_08_091152_create_catalog_and_customer_tables.php`
- `2026_05_08_091153_create_order_and_payment_tables.php`
- `2026_05_08_091153_create_whatsapp_and_automation_tables.php`
- `2026_05_08_091154_create_inventory_and_tags_tables.php`
- `2026_05_08_091154_create_security_and_platform_tables.php`
- `2026_05_08_091155_create_notifications_table.php`

## Live Table List

The migrated database currently contains these application tables:

- `businesses`
- `users`
- `plans`
- `subscriptions`
- `categories`
- `products`
- `customers`
- `orders`
- `order_items`
- `order_status_histories`
- `couriers`
- `whatsapp_templates`
- `whatsapp_messages`
- `payments`
- `settings`
- `payment_methods`
- `suppliers`
- `purchases`
- `purchase_items`
- `stock_movements`
- `stock_adjustments`
- `tags`
- `customer_tag`
- `automation_rules`
- `subscription_payments`
- `activity_logs`
- `login_histories`
- `whatsapp_api_settings`
- `whatsapp_incoming_messages`
- `whatsapp_message_statuses`
- `notifications`

Laravel support tables also exist:

- `migrations`
- `cache`
- `cache_locks`
- `jobs`
- `job_batches`
- `failed_jobs`
- `sessions`
- `password_reset_tokens`

## Core Business Schema

### `businesses`
- `id`
- `business_name`
- `owner_name`
- `email`
- `phone`
- `whatsapp_number`
- `address`
- `city`
- `logo`
- `currency`
- `timezone`
- `status`
- `deleted_at`
- `created_at`
- `updated_at`

### `users`
- `id`
- `business_id`
- `name`
- `email`
- `phone`
- `role`
- `status`
- `email_verified_at`
- `last_login_at`
- `password`
- `remember_token`
- `deleted_at`
- `created_at`
- `updated_at`

### `plans`
- `id`
- `plan_name`
- `slug`
- `monthly_price`
- `yearly_price`
- `order_limit`
- `product_limit`
- `user_limit`
- `whatsapp_message_limit`
- `features`
- `status`
- `deleted_at`
- `created_at`
- `updated_at`

### `subscriptions`
- `id`
- `business_id`
- `plan_id`
- `start_date`
- `end_date`
- `billing_cycle`
- `status`
- `order_limit_override`
- `product_limit_override`
- `user_limit_override`
- `whatsapp_message_limit_override`
- `activated_by`
- `notes`
- `deleted_at`
- `created_at`
- `updated_at`

## Catalog Schema

### `categories`
- `id`
- `business_id`
- `category_name`
- `category_image`
- `status`
- `deleted_at`
- `created_at`
- `updated_at`

### `products`
- `id`
- `business_id`
- `category_id`
- `product_name`
- `sku`
- `product_code`
- `product_image`
- `purchase_price`
- `sale_price`
- `stock_quantity`
- `low_stock_alert`
- `description`
- `status`
- `deleted_at`
- `created_at`
- `updated_at`

## Customer Schema

### `customers`
- `id`
- `business_id`
- `customer_name`
- `whatsapp_number`
- `whatsapp_normalized`
- `phone`
- `email`
- `address`
- `city`
- `notes`
- `follow_up_at`
- `follow_up_notes`
- `is_vip`
- `lifetime_value`
- `status`
- `deleted_at`
- `created_at`
- `updated_at`

### `tags`
- `id`
- `business_id`
- `name`
- `slug`
- `type`
- `color`
- `status`
- `created_at`
- `updated_at`

### `customer_tag`
- `customer_id`
- `tag_id`

## Order Schema

### `orders`
- `id`
- `business_id`
- `customer_id`
- `order_number`
- `order_date`
- `subtotal`
- `discount`
- `delivery_charges`
- `total_amount`
- `paid_amount`
- `remaining_amount`
- `payment_status`
- `payment_method`
- `order_status`
- `courier_id`
- `tracking_number`
- `source_channel`
- `shipping_city`
- `shipping_address`
- `customer_note`
- `admin_note`
- `created_by`
- `packed_by`
- `delivered_at`
- `cancelled_at`
- `deleted_at`
- `created_at`
- `updated_at`

### `order_items`
- `id`
- `order_id`
- `product_id`
- `product_name`
- `quantity`
- `price`
- `purchase_price`
- `total`
- `created_at`
- `updated_at`

### `order_status_histories`
- `id`
- `business_id`
- `order_id`
- `old_status`
- `new_status`
- `note`
- `changed_by`
- `created_at`
- `updated_at`

### `payments`
- `id`
- `business_id`
- `order_id`
- `payment_method`
- `amount`
- `transaction_id`
- `payment_proof`
- `notes`
- `received_at`
- `created_by`
- `created_at`
- `updated_at`

### `couriers`
- `id`
- `business_id`
- `courier_name`
- `contact_number`
- `tracking_url`
- `status`
- `deleted_at`
- `created_at`
- `updated_at`

## WhatsApp Schema

### `whatsapp_templates`
- `id`
- `business_id`
- `template_name`
- `template_type`
- `category`
- `language`
- `message_body`
- `variables`
- `approval_status`
- `meta_template_id`
- `is_default`
- `status`
- `deleted_at`
- `created_at`
- `updated_at`

### `whatsapp_messages`
- `id`
- `business_id`
- `customer_id`
- `order_id`
- `template_id`
- `phone_number`
- `message_body`
- `send_type`
- `status`
- `provider_message_id`
- `api_response`
- `sent_by`
- `sent_at`
- `created_at`
- `updated_at`

### `whatsapp_api_settings`
- `id`
- `business_id`
- `phone_number_id`
- `business_account_id`
- `access_token`
- `webhook_verify_token`
- `app_secret`
- `api_status`
- `created_at`
- `updated_at`

### `whatsapp_incoming_messages`
- `id`
- `business_id`
- `customer_id`
- `order_id`
- `from_number`
- `message_type`
- `message_body`
- `media_url`
- `message_id`
- `status_payload`
- `direction`
- `is_read`
- `received_at`
- `created_at`
- `updated_at`

### `whatsapp_message_statuses`
- `id`
- `whatsapp_message_id`
- `meta_message_id`
- `status`
- `payload`
- `status_at`
- `created_at`
- `updated_at`

## Inventory Schema

### `suppliers`
- `id`
- `business_id`
- `supplier_name`
- `contact_person`
- `phone`
- `email`
- `address`
- `city`
- `notes`
- `status`
- `deleted_at`
- `created_at`
- `updated_at`

### `purchases`
- `id`
- `business_id`
- `supplier_id`
- `reference_no`
- `purchase_date`
- `subtotal`
- `total_amount`
- `notes`
- `created_by`
- `created_at`
- `updated_at`

### `purchase_items`
- `id`
- `purchase_id`
- `product_id`
- `product_name`
- `quantity`
- `cost_price`
- `total`
- `created_at`
- `updated_at`

### `stock_movements`
- `id`
- `business_id`
- `product_id`
- `reference_type`
- `reference_id`
- `movement_type`
- `quantity`
- `stock_before`
- `stock_after`
- `notes`
- `created_by`
- `created_at`
- `updated_at`

### `stock_adjustments`
- `id`
- `business_id`
- `product_id`
- `adjustment_type`
- `quantity`
- `reason`
- `created_by`
- `adjusted_at`
- `created_at`
- `updated_at`

## Platform and Security Schema

### `settings`
- `id`
- `business_id`
- `default_currency`
- `default_order_status`
- `default_whatsapp_template_id`
- `invoice_footer_text`
- `meta`
- `created_at`
- `updated_at`

### `payment_methods`
- `id`
- `business_id`
- `name`
- `code`
- `type`
- `status`
- `created_at`
- `updated_at`

### `automation_rules`
- `id`
- `business_id`
- `trigger_event`
- `template_id`
- `send_via`
- `delay_minutes`
- `is_enabled`
- `settings`
- `created_at`
- `updated_at`

### `subscription_payments`
- `id`
- `business_id`
- `plan_id`
- `amount`
- `payment_method`
- `transaction_id`
- `screenshot`
- `status`
- `approved_by`
- `approved_at`
- `notes`
- `created_at`
- `updated_at`

### `activity_logs`
- `id`
- `user_id`
- `business_id`
- `action`
- `description`
- `ip_address`
- `user_agent`
- `metadata`
- `created_at`
- `updated_at`

### `login_histories`
- `id`
- `user_id`
- `business_id`
- `ip_address`
- `user_agent`
- `logged_in_at`
- `logged_out_at`
- `created_at`
- `updated_at`

## Key Relationships

- A `business` has many `users`, `products`, `customers`, `orders`, `couriers`, `templates`, `suppliers`, and `subscriptions`.
- A `user` belongs to a `business`.
- A `customer` belongs to a `business` and has many `orders`.
- A `product` belongs to a `business` and optionally to a `category`.
- An `order` belongs to a `business`, a `customer`, and optionally a `courier`.
- An `order` has many `order_items`, `payments`, and `order_status_histories`.
- An `order_item` belongs to an `order` and optionally a `product`.
- A `subscription` belongs to a `business` and a `plan`.
- A `whatsapp_message` can belong to a `customer`, `order`, and `template`.
- A `customer` can have many `tags` through `customer_tag`.

## Migration Source Files

Primary schema definitions live here:

- [0001_01_01_000000_create_users_table.php](/D:/Business/Whatsapp%20Business%20Seller/database/migrations/0001_01_01_000000_create_users_table.php)
- [2026_05_08_091152_create_business_and_subscription_tables.php](/D:/Business/Whatsapp%20Business%20Seller/database/migrations/2026_05_08_091152_create_business_and_subscription_tables.php)
- [2026_05_08_091152_create_catalog_and_customer_tables.php](/D:/Business/Whatsapp%20Business%20Seller/database/migrations/2026_05_08_091152_create_catalog_and_customer_tables.php)
- [2026_05_08_091153_create_order_and_payment_tables.php](/D:/Business/Whatsapp%20Business%20Seller/database/migrations/2026_05_08_091153_create_order_and_payment_tables.php)
- [2026_05_08_091153_create_whatsapp_and_automation_tables.php](/D:/Business/Whatsapp%20Business%20Seller/database/migrations/2026_05_08_091153_create_whatsapp_and_automation_tables.php)
- [2026_05_08_091154_create_inventory_and_tags_tables.php](/D:/Business/Whatsapp%20Business%20Seller/database/migrations/2026_05_08_091154_create_inventory_and_tags_tables.php)
- [2026_05_08_091154_create_security_and_platform_tables.php](/D:/Business/Whatsapp%20Business%20Seller/database/migrations/2026_05_08_091154_create_security_and_platform_tables.php)
- [2026_05_08_091155_create_notifications_table.php](/D:/Business/Whatsapp%20Business%20Seller/database/migrations/2026_05_08_091155_create_notifications_table.php)
