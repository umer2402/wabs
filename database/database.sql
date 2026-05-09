-- WhatsApp Order Management Tool
-- MySQL / MariaDB schema export
-- Import this file into an empty database, then run:
-- php artisan db:seed
-- Do not run php artisan migrate --seed immediately after importing this file.

SET NAMES utf8mb4;
SET time_zone = '+05:00';

CREATE TABLE IF NOT EXISTS `businesses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_name` VARCHAR(255) NOT NULL,
    `owner_name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NULL,
    `phone` VARCHAR(20) NULL,
    `whatsapp_number` VARCHAR(20) NULL,
    `address` TEXT NULL,
    `city` VARCHAR(255) NULL,
    `logo` VARCHAR(255) NULL,
    `currency` VARCHAR(10) NOT NULL DEFAULT 'Rs.',
    `timezone` VARCHAR(255) NOT NULL DEFAULT 'Asia/Karachi',
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `businesses_email_index` (`email`),
    KEY `businesses_city_index` (`city`),
    KEY `businesses_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plans` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `plan_name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `monthly_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `yearly_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `order_limit` INT UNSIGNED NULL,
    `product_limit` INT UNSIGNED NULL,
    `user_limit` INT UNSIGNED NULL,
    `whatsapp_message_limit` INT UNSIGNED NULL,
    `features` JSON NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `plans_slug_unique` (`slug`),
    KEY `plans_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NULL,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `role` VARCHAR(255) NOT NULL DEFAULT 'business_admin',
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `last_login_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    KEY `users_phone_index` (`phone`),
    KEY `users_role_index` (`role`),
    KEY `users_status_index` (`status`),
    KEY `users_business_id_foreign` (`business_id`),
    CONSTRAINT `users_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `category_name` VARCHAR(255) NOT NULL,
    `category_image` VARCHAR(255) NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `categories_business_id_category_name_unique` (`business_id`, `category_name`),
    KEY `categories_status_index` (`status`),
    CONSTRAINT `categories_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `customers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `customer_name` VARCHAR(255) NOT NULL,
    `whatsapp_number` VARCHAR(20) NOT NULL,
    `whatsapp_normalized` VARCHAR(20) NULL,
    `phone` VARCHAR(20) NULL,
    `email` VARCHAR(255) NULL,
    `address` TEXT NULL,
    `city` VARCHAR(255) NULL,
    `notes` TEXT NULL,
    `follow_up_at` TIMESTAMP NULL DEFAULT NULL,
    `follow_up_notes` TEXT NULL,
    `is_vip` TINYINT(1) NOT NULL DEFAULT 0,
    `lifetime_value` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `customers_whatsapp_normalized_index` (`whatsapp_normalized`),
    KEY `customers_phone_index` (`phone`),
    KEY `customers_email_index` (`email`),
    KEY `customers_city_index` (`city`),
    KEY `customers_follow_up_at_index` (`follow_up_at`),
    KEY `customers_is_vip_index` (`is_vip`),
    KEY `customers_status_index` (`status`),
    KEY `customers_business_id_customer_name_index` (`business_id`, `customer_name`),
    CONSTRAINT `customers_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `couriers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `courier_name` VARCHAR(255) NOT NULL,
    `contact_number` VARCHAR(20) NULL,
    `tracking_url` VARCHAR(255) NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `couriers_business_id_courier_name_unique` (`business_id`, `courier_name`),
    KEY `couriers_status_index` (`status`),
    CONSTRAINT `couriers_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `default_currency` VARCHAR(10) NOT NULL DEFAULT 'Rs.',
    `default_order_status` VARCHAR(255) NOT NULL DEFAULT 'New',
    `default_whatsapp_template_id` BIGINT UNSIGNED NULL,
    `invoice_footer_text` TEXT NULL,
    `meta` JSON NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `settings_business_id_unique` (`business_id`),
    CONSTRAINT `settings_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `category_id` BIGINT UNSIGNED NULL,
    `product_name` VARCHAR(255) NOT NULL,
    `sku` VARCHAR(255) NULL,
    `product_code` VARCHAR(255) NULL,
    `product_image` VARCHAR(255) NULL,
    `purchase_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `sale_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `stock_quantity` INT NOT NULL DEFAULT 0,
    `low_stock_alert` INT UNSIGNED NOT NULL DEFAULT 0,
    `description` TEXT NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `products_business_id_sku_unique` (`business_id`, `sku`),
    UNIQUE KEY `products_business_id_product_code_unique` (`business_id`, `product_code`),
    KEY `products_status_index` (`status`),
    KEY `products_business_id_product_name_index` (`business_id`, `product_name`),
    KEY `products_business_id_stock_quantity_index` (`business_id`, `stock_quantity`),
    KEY `products_category_id_foreign` (`category_id`),
    CONSTRAINT `products_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `products_category_id_foreign`
        FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subscriptions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `plan_id` BIGINT UNSIGNED NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `billing_cycle` VARCHAR(255) NOT NULL DEFAULT 'monthly',
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `order_limit_override` INT UNSIGNED NULL,
    `product_limit_override` INT UNSIGNED NULL,
    `user_limit_override` INT UNSIGNED NULL,
    `whatsapp_message_limit_override` INT UNSIGNED NULL,
    `activated_by` BIGINT UNSIGNED NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `subscriptions_status_index` (`status`),
    KEY `subscriptions_plan_id_foreign` (`plan_id`),
    KEY `subscriptions_activated_by_foreign` (`activated_by`),
    CONSTRAINT `subscriptions_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `subscriptions_plan_id_foreign`
        FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`)
        ON DELETE RESTRICT,
    CONSTRAINT `subscriptions_activated_by_foreign`
        FOREIGN KEY (`activated_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `whatsapp_templates` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `template_name` VARCHAR(255) NOT NULL,
    `template_type` VARCHAR(255) NOT NULL,
    `category` VARCHAR(255) NULL,
    `language` VARCHAR(255) NOT NULL DEFAULT 'en',
    `message_body` LONGTEXT NOT NULL,
    `variables` JSON NULL,
    `approval_status` VARCHAR(255) NOT NULL DEFAULT 'Draft',
    `meta_template_id` VARCHAR(255) NULL,
    `is_default` TINYINT(1) NOT NULL DEFAULT 0,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `whatsapp_templates_business_id_template_name_unique` (`business_id`, `template_name`),
    KEY `whatsapp_templates_template_type_index` (`template_type`),
    KEY `whatsapp_templates_category_index` (`category`),
    KEY `whatsapp_templates_approval_status_index` (`approval_status`),
    KEY `whatsapp_templates_meta_template_id_index` (`meta_template_id`),
    KEY `whatsapp_templates_status_index` (`status`),
    CONSTRAINT `whatsapp_templates_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `orders` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `order_number` VARCHAR(255) NOT NULL,
    `order_date` DATE NOT NULL,
    `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `discount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `delivery_charges` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `paid_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `remaining_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `payment_status` VARCHAR(255) NOT NULL DEFAULT 'Unpaid',
    `payment_method` VARCHAR(255) NOT NULL DEFAULT 'COD',
    `order_status` VARCHAR(255) NOT NULL DEFAULT 'New',
    `courier_id` BIGINT UNSIGNED NULL,
    `tracking_number` VARCHAR(255) NULL,
    `source_channel` VARCHAR(255) NOT NULL DEFAULT 'WhatsApp',
    `shipping_city` VARCHAR(255) NULL,
    `shipping_address` TEXT NULL,
    `customer_note` TEXT NULL,
    `admin_note` TEXT NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `packed_by` BIGINT UNSIGNED NULL,
    `delivered_at` TIMESTAMP NULL DEFAULT NULL,
    `cancelled_at` TIMESTAMP NULL DEFAULT NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `orders_order_number_unique` (`order_number`),
    KEY `orders_order_date_index` (`order_date`),
    KEY `orders_payment_status_index` (`payment_status`),
    KEY `orders_payment_method_index` (`payment_method`),
    KEY `orders_order_status_index` (`order_status`),
    KEY `orders_tracking_number_index` (`tracking_number`),
    KEY `orders_source_channel_index` (`source_channel`),
    KEY `orders_shipping_city_index` (`shipping_city`),
    KEY `orders_business_id_order_status_index` (`business_id`, `order_status`),
    KEY `orders_business_id_payment_status_index` (`business_id`, `payment_status`),
    KEY `orders_customer_id_foreign` (`customer_id`),
    KEY `orders_courier_id_foreign` (`courier_id`),
    KEY `orders_created_by_foreign` (`created_by`),
    KEY `orders_packed_by_foreign` (`packed_by`),
    CONSTRAINT `orders_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `orders_customer_id_foreign`
        FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
        ON DELETE RESTRICT,
    CONSTRAINT `orders_courier_id_foreign`
        FOREIGN KEY (`courier_id`) REFERENCES `couriers` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `orders_created_by_foreign`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `orders_packed_by_foreign`
        FOREIGN KEY (`packed_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NULL,
    `product_name` VARCHAR(255) NOT NULL,
    `quantity` INT UNSIGNED NOT NULL,
    `price` DECIMAL(12,2) NOT NULL,
    `purchase_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total` DECIMAL(12,2) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `order_items_product_id_foreign` (`product_id`),
    CONSTRAINT `order_items_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `order_items_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_status_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `old_status` VARCHAR(255) NULL,
    `new_status` VARCHAR(255) NOT NULL,
    `note` TEXT NULL,
    `changed_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `order_status_histories_new_status_index` (`new_status`),
    KEY `order_status_histories_changed_by_foreign` (`changed_by`),
    CONSTRAINT `order_status_histories_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `order_status_histories_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `order_status_histories_changed_by_foreign`
        FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `payment_method` VARCHAR(255) NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `transaction_id` VARCHAR(255) NULL,
    `payment_proof` VARCHAR(255) NULL,
    `notes` TEXT NULL,
    `received_at` TIMESTAMP NULL DEFAULT NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `payments_payment_method_index` (`payment_method`),
    KEY `payments_transaction_id_index` (`transaction_id`),
    KEY `payments_received_at_index` (`received_at`),
    KEY `payments_created_by_foreign` (`created_by`),
    CONSTRAINT `payments_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `payments_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `payments_created_by_foreign`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `whatsapp_messages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `customer_id` BIGINT UNSIGNED NULL,
    `order_id` BIGINT UNSIGNED NULL,
    `template_id` BIGINT UNSIGNED NULL,
    `phone_number` VARCHAR(20) NOT NULL,
    `message_body` LONGTEXT NOT NULL,
    `send_type` VARCHAR(255) NOT NULL DEFAULT 'click_to_send',
    `status` VARCHAR(255) NOT NULL DEFAULT 'opened',
    `provider_message_id` VARCHAR(255) NULL,
    `api_response` LONGTEXT NULL,
    `sent_by` BIGINT UNSIGNED NULL,
    `sent_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `whatsapp_messages_phone_number_index` (`phone_number`),
    KEY `whatsapp_messages_send_type_index` (`send_type`),
    KEY `whatsapp_messages_status_index` (`status`),
    KEY `whatsapp_messages_provider_message_id_index` (`provider_message_id`),
    KEY `whatsapp_messages_sent_at_index` (`sent_at`),
    KEY `whatsapp_messages_customer_id_foreign` (`customer_id`),
    KEY `whatsapp_messages_order_id_foreign` (`order_id`),
    KEY `whatsapp_messages_template_id_foreign` (`template_id`),
    KEY `whatsapp_messages_sent_by_foreign` (`sent_by`),
    CONSTRAINT `whatsapp_messages_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `whatsapp_messages_customer_id_foreign`
        FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `whatsapp_messages_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `whatsapp_messages_template_id_foreign`
        FOREIGN KEY (`template_id`) REFERENCES `whatsapp_templates` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `whatsapp_messages_sent_by_foreign`
        FOREIGN KEY (`sent_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `whatsapp_api_settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `phone_number_id` VARCHAR(255) NULL,
    `business_account_id` VARCHAR(255) NULL,
    `access_token` LONGTEXT NULL,
    `webhook_verify_token` VARCHAR(255) NULL,
    `app_secret` VARCHAR(255) NULL,
    `api_status` VARCHAR(255) NOT NULL DEFAULT 'inactive',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `whatsapp_api_settings_business_id_unique` (`business_id`),
    KEY `whatsapp_api_settings_api_status_index` (`api_status`),
    CONSTRAINT `whatsapp_api_settings_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `whatsapp_incoming_messages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NULL,
    `customer_id` BIGINT UNSIGNED NULL,
    `order_id` BIGINT UNSIGNED NULL,
    `from_number` VARCHAR(20) NOT NULL,
    `message_type` VARCHAR(255) NOT NULL DEFAULT 'text',
    `message_body` LONGTEXT NULL,
    `media_url` VARCHAR(255) NULL,
    `message_id` VARCHAR(255) NULL,
    `status_payload` JSON NULL,
    `direction` VARCHAR(255) NOT NULL DEFAULT 'incoming',
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `received_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `whatsapp_incoming_messages_message_id_unique` (`message_id`),
    KEY `whatsapp_incoming_messages_from_number_index` (`from_number`),
    KEY `whatsapp_incoming_messages_message_type_index` (`message_type`),
    KEY `whatsapp_incoming_messages_direction_index` (`direction`),
    KEY `whatsapp_incoming_messages_is_read_index` (`is_read`),
    KEY `whatsapp_incoming_messages_received_at_index` (`received_at`),
    KEY `whatsapp_incoming_messages_business_id_foreign` (`business_id`),
    KEY `whatsapp_incoming_messages_customer_id_foreign` (`customer_id`),
    KEY `whatsapp_incoming_messages_order_id_foreign` (`order_id`),
    CONSTRAINT `whatsapp_incoming_messages_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `whatsapp_incoming_messages_customer_id_foreign`
        FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `whatsapp_incoming_messages_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `whatsapp_message_statuses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `whatsapp_message_id` BIGINT UNSIGNED NOT NULL,
    `meta_message_id` VARCHAR(255) NULL,
    `status` VARCHAR(255) NOT NULL,
    `payload` JSON NULL,
    `status_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `whatsapp_message_statuses_meta_message_id_index` (`meta_message_id`),
    KEY `whatsapp_message_statuses_status_index` (`status`),
    KEY `whatsapp_message_statuses_status_at_index` (`status_at`),
    CONSTRAINT `whatsapp_message_statuses_whatsapp_message_id_foreign`
        FOREIGN KEY (`whatsapp_message_id`) REFERENCES `whatsapp_messages` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `automation_rules` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `trigger_event` VARCHAR(255) NOT NULL,
    `template_id` BIGINT UNSIGNED NULL,
    `send_via` VARCHAR(255) NOT NULL DEFAULT 'click_to_send',
    `delay_minutes` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
    `settings` JSON NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `automation_rules_trigger_event_index` (`trigger_event`),
    KEY `automation_rules_is_enabled_index` (`is_enabled`),
    KEY `automation_rules_template_id_foreign` (`template_id`),
    CONSTRAINT `automation_rules_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `automation_rules_template_id_foreign`
        FOREIGN KEY (`template_id`) REFERENCES `whatsapp_templates` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `suppliers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `supplier_name` VARCHAR(255) NOT NULL,
    `contact_person` VARCHAR(255) NULL,
    `phone` VARCHAR(20) NULL,
    `email` VARCHAR(255) NULL,
    `address` TEXT NULL,
    `city` VARCHAR(255) NULL,
    `notes` TEXT NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `suppliers_city_index` (`city`),
    KEY `suppliers_status_index` (`status`),
    CONSTRAINT `suppliers_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_methods` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NULL,
    `name` VARCHAR(255) NOT NULL,
    `code` VARCHAR(255) NOT NULL,
    `type` VARCHAR(255) NOT NULL DEFAULT 'manual',
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `payment_methods_business_id_code_unique` (`business_id`, `code`),
    KEY `payment_methods_status_index` (`status`),
    CONSTRAINT `payment_methods_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tags` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NULL,
    `type` VARCHAR(255) NOT NULL DEFAULT 'customer',
    `color` VARCHAR(255) NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `tags_business_id_slug_unique` (`business_id`, `slug`),
    KEY `tags_type_index` (`type`),
    KEY `tags_status_index` (`status`),
    CONSTRAINT `tags_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `customer_tag` (
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `tag_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`customer_id`, `tag_id`),
    KEY `customer_tag_tag_id_foreign` (`tag_id`),
    CONSTRAINT `customer_tag_customer_id_foreign`
        FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `customer_tag_tag_id_foreign`
        FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `purchases` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `supplier_id` BIGINT UNSIGNED NULL,
    `reference_no` VARCHAR(255) NULL,
    `purchase_date` DATE NOT NULL,
    `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `notes` TEXT NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `purchases_business_id_reference_no_unique` (`business_id`, `reference_no`),
    KEY `purchases_purchase_date_index` (`purchase_date`),
    KEY `purchases_supplier_id_foreign` (`supplier_id`),
    KEY `purchases_created_by_foreign` (`created_by`),
    CONSTRAINT `purchases_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `purchases_supplier_id_foreign`
        FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `purchases_created_by_foreign`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `purchase_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `purchase_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NULL,
    `product_name` VARCHAR(255) NOT NULL,
    `quantity` INT UNSIGNED NOT NULL,
    `cost_price` DECIMAL(12,2) NOT NULL,
    `total` DECIMAL(12,2) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `purchase_items_product_id_foreign` (`product_id`),
    CONSTRAINT `purchase_items_purchase_id_foreign`
        FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `purchase_items_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `stock_adjustments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `adjustment_type` VARCHAR(255) NOT NULL,
    `quantity` INT NOT NULL,
    `reason` TEXT NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `adjusted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `stock_adjustments_adjustment_type_index` (`adjustment_type`),
    KEY `stock_adjustments_adjusted_at_index` (`adjusted_at`),
    KEY `stock_adjustments_created_by_foreign` (`created_by`),
    CONSTRAINT `stock_adjustments_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `stock_adjustments_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `stock_adjustments_created_by_foreign`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `stock_movements` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `reference_type` VARCHAR(255) NULL,
    `reference_id` BIGINT UNSIGNED NULL,
    `movement_type` VARCHAR(255) NOT NULL,
    `quantity` INT NOT NULL,
    `stock_before` INT NOT NULL DEFAULT 0,
    `stock_after` INT NOT NULL DEFAULT 0,
    `notes` TEXT NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `stock_movements_reference_type_index` (`reference_type`),
    KEY `stock_movements_reference_id_index` (`reference_id`),
    KEY `stock_movements_movement_type_index` (`movement_type`),
    KEY `stock_movements_created_by_foreign` (`created_by`),
    CONSTRAINT `stock_movements_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `stock_movements_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `stock_movements_created_by_foreign`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL,
    `business_id` BIGINT UNSIGNED NULL,
    `action` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `metadata` JSON NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `activity_logs_action_index` (`action`),
    KEY `activity_logs_user_id_foreign` (`user_id`),
    KEY `activity_logs_business_id_foreign` (`business_id`),
    CONSTRAINT `activity_logs_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL,
    CONSTRAINT `activity_logs_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `login_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `business_id` BIGINT UNSIGNED NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `logged_in_at` TIMESTAMP NULL DEFAULT NULL,
    `logged_out_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `login_histories_logged_in_at_index` (`logged_in_at`),
    KEY `login_histories_logged_out_at_index` (`logged_out_at`),
    KEY `login_histories_business_id_foreign` (`business_id`),
    CONSTRAINT `login_histories_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `login_histories_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subscription_payments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `business_id` BIGINT UNSIGNED NOT NULL,
    `plan_id` BIGINT UNSIGNED NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `payment_method` VARCHAR(255) NOT NULL,
    `transaction_id` VARCHAR(255) NULL,
    `screenshot` VARCHAR(255) NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'pending',
    `approved_by` BIGINT UNSIGNED NULL,
    `approved_at` TIMESTAMP NULL DEFAULT NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `subscription_payments_payment_method_index` (`payment_method`),
    KEY `subscription_payments_transaction_id_index` (`transaction_id`),
    KEY `subscription_payments_status_index` (`status`),
    KEY `subscription_payments_approved_by_foreign` (`approved_by`),
    CONSTRAINT `subscription_payments_business_id_foreign`
        FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `subscription_payments_plan_id_foreign`
        FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`)
        ON DELETE RESTRICT,
    CONSTRAINT `subscription_payments_approved_by_foreign`
        FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notifications` (
    `id` CHAR(36) NOT NULL,
    `type` VARCHAR(255) NOT NULL,
    `notifiable_type` VARCHAR(255) NOT NULL,
    `notifiable_id` BIGINT UNSIGNED NOT NULL,
    `data` TEXT NOT NULL,
    `read_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`, `notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
