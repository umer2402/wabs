<?php

namespace Database\Seeders;

use App\Models\AutomationRule;
use App\Models\Category;
use App\Models\Courier;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Setting;
use App\Models\StockAdjustment;
use App\Models\SubscriptionPayment;
use App\Models\Supplier;
use App\Models\Tag;
use App\Models\User;
use App\Models\WhatsAppIncomingMessage;
use App\Models\WhatsAppTemplate;
use App\Services\OrderService;
use App\Services\PhoneNumberService;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $business = \App\Models\Business::where('email', 'business@example.com')->firstOrFail();
        $businessAdmin = User::where('email', 'owner@example.com')->firstOrFail();
        $phoneService = app(PhoneNumberService::class);
        $orderService = app(OrderService::class);
        $stockService = app(StockService::class);

        $categories = collect([
            ['category_name' => 'Women Fashion'],
            ['category_name' => 'Electronics'],
            ['category_name' => 'Beauty'],
        ])->map(function ($row) use ($business) {
            return Category::updateOrCreate(
                ['business_id' => $business->id, 'category_name' => $row['category_name']],
                ['status' => 'active']
            );
        })->keyBy('category_name');

        $products = collect([
            [
                'category' => 'Women Fashion',
                'product_name' => 'Premium Lawn Suit',
                'sku' => 'PLS-001',
                'product_code' => 'PLS001',
                'purchase_price' => 1800,
                'sale_price' => 2800,
                'stock_quantity' => 45,
                'low_stock_alert' => 8,
                'description' => '3 piece stitched lawn suit.',
            ],
            [
                'category' => 'Electronics',
                'product_name' => 'Bluetooth Earbuds',
                'sku' => 'BTE-002',
                'product_code' => 'BTE002',
                'purchase_price' => 1200,
                'sale_price' => 2200,
                'stock_quantity' => 30,
                'low_stock_alert' => 5,
                'description' => 'Wireless earbuds with charging case.',
            ],
            [
                'category' => 'Beauty',
                'product_name' => 'Vitamin C Serum',
                'sku' => 'VCS-003',
                'product_code' => 'VCS003',
                'purchase_price' => 600,
                'sale_price' => 1150,
                'stock_quantity' => 55,
                'low_stock_alert' => 10,
                'description' => 'Brightening serum for skincare routine.',
            ],
        ])->map(function ($row) use ($business, $categories) {
            return Product::updateOrCreate(
                ['business_id' => $business->id, 'sku' => $row['sku']],
                [
                    'category_id' => $categories[$row['category']]->id,
                    'product_name' => $row['product_name'],
                    'product_code' => $row['product_code'],
                    'purchase_price' => $row['purchase_price'],
                    'sale_price' => $row['sale_price'],
                    'stock_quantity' => $row['stock_quantity'],
                    'low_stock_alert' => $row['low_stock_alert'],
                    'description' => $row['description'],
                    'status' => 'active',
                ]
            );
        })->keyBy('sku');

        $customers = collect([
            [
                'customer_name' => 'Ali Raza',
                'whatsapp_number' => '03004561234',
                'phone' => '03004561234',
                'city' => 'Karachi',
                'address' => 'Gulshan-e-Iqbal, Karachi',
                'notes' => 'Prefers COD.',
                'tag' => 'Repeat Buyer',
            ],
            [
                'customer_name' => 'Sana Ahmed',
                'whatsapp_number' => '923001234567',
                'phone' => '03001234567',
                'city' => 'Lahore',
                'address' => 'Johar Town, Lahore',
                'notes' => 'Interested in beauty products.',
                'tag' => 'VIP',
            ],
        ])->map(function ($row) use ($business, $phoneService) {
            return Customer::updateOrCreate(
                ['business_id' => $business->id, 'whatsapp_normalized' => $phoneService->normalize($row['whatsapp_number'])],
                [
                    'customer_name' => $row['customer_name'],
                    'whatsapp_number' => $row['whatsapp_number'],
                    'phone' => $row['phone'],
                    'city' => $row['city'],
                    'address' => $row['address'],
                    'notes' => $row['notes'],
                    'status' => 'active',
                ]
            );
        })->keyBy('customer_name');

        foreach ($customers as $customer) {
            $tag = Tag::where('business_id', $business->id)
                ->where('name', $customer->customer_name === 'Sana Ahmed' ? 'VIP' : 'Repeat Buyer')
                ->first();
            $customer->tags()->syncWithoutDetaching($tag?->id);
        }

        foreach (config('womt.default_couriers') as $name) {
            Courier::updateOrCreate(
                ['business_id' => $business->id, 'courier_name' => $name],
                [
                    'contact_number' => '042-1234567',
                    'tracking_url' => 'https://tracking.example.com/{tracking_number}',
                    'status' => 'active',
                ]
            );
        }

        $templates = [
            [
                'template_name' => 'Order Confirmation Default',
                'template_type' => 'Order Confirmation',
                'message_body' => "Dear {customer_name}, your order #{order_number} has been confirmed.\nTotal Amount: Rs. {total_amount}\nThank you for shopping with {business_name}.",
                'is_default' => true,
            ],
            [
                'template_name' => 'Order Shipped Default',
                'template_type' => 'Order Shipped',
                'message_body' => "Dear {customer_name}, your order #{order_number} has been shipped.\nTracking Number: {tracking_number}\nThank you for shopping with {business_name}.",
                'is_default' => true,
            ],
            [
                'template_name' => 'Payment Reminder Default',
                'template_type' => 'Payment Reminder',
                'message_body' => "Dear {customer_name}, remaining payment for order #{order_number} is Rs. {remaining_amount}.",
                'is_default' => true,
            ],
        ];

        foreach ($templates as $template) {
            $record = WhatsAppTemplate::updateOrCreate(
                ['business_id' => $business->id, 'template_name' => $template['template_name']],
                [
                    'template_type' => $template['template_type'],
                    'message_body' => $template['message_body'],
                    'language' => 'en',
                    'approval_status' => 'Draft',
                    'status' => 'active',
                    'is_default' => $template['is_default'],
                ]
            );

            if ($template['is_default']) {
                Setting::where('business_id', $business->id)
                    ->update(['default_whatsapp_template_id' => $record->id]);
            }
        }

        $shippedTemplate = WhatsAppTemplate::where('business_id', $business->id)
            ->where('template_type', 'Order Shipped')
            ->first();

        if ($shippedTemplate) {
            AutomationRule::updateOrCreate(
                ['business_id' => $business->id, 'trigger_event' => 'order_shipped'],
                [
                    'template_id' => $shippedTemplate->id,
                    'send_via' => 'click_to_send',
                    'delay_minutes' => 0,
                    'is_enabled' => true,
                ]
            );
        }

        $supplier = Supplier::updateOrCreate(
            ['business_id' => $business->id, 'supplier_name' => 'Karachi Wholesale House'],
            [
                'contact_person' => 'Asad',
                'phone' => '03009998888',
                'city' => 'Karachi',
                'status' => 'active',
            ]
        );

        if (! Purchase::where('business_id', $business->id)->exists()) {
            DB::transaction(function () use ($business, $businessAdmin, $supplier, $products, $stockService) {
                $purchase = Purchase::create([
                    'business_id' => $business->id,
                    'supplier_id' => $supplier->id,
                    'reference_no' => 'PO-0001',
                    'purchase_date' => now()->subDays(15)->toDateString(),
                    'subtotal' => 9600,
                    'total_amount' => 9600,
                    'notes' => 'Initial stock purchase',
                    'created_by' => $businessAdmin->id,
                ]);

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $products['BTE-002']->id,
                    'product_name' => $products['BTE-002']->product_name,
                    'quantity' => 5,
                    'cost_price' => 1200,
                    'total' => 6000,
                ]);

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $products['VCS-003']->id,
                    'product_name' => $products['VCS-003']->product_name,
                    'quantity' => 6,
                    'cost_price' => 600,
                    'total' => 3600,
                ]);

                $purchase->load('items.product');
                $stockService->addForPurchase($purchase, $businessAdmin);
            });
        }

        if (! Order::where('business_id', $business->id)->exists()) {
            $order1 = $orderService->create($business, [
                'customer_id' => $customers['Ali Raza']->id,
                'order_date' => now()->subDays(2)->toDateString(),
                'discount' => 100,
                'delivery_charges' => 250,
                'paid_amount' => 1000,
                'payment_method' => 'COD',
                'order_status' => 'Confirmed',
                'courier_id' => Courier::where('business_id', $business->id)->where('courier_name', 'Leopards')->value('id'),
                'tracking_number' => 'LEO123456',
                'shipping_city' => 'Karachi',
                'shipping_address' => 'Gulshan-e-Iqbal, Karachi',
                'items' => [
                    ['product_id' => $products['PLS-001']->id, 'quantity' => 1, 'price' => 2800],
                ],
            ], $businessAdmin);

            $orderService->updateStatus($order1, [
                'order_status' => 'Shipped',
                'courier_id' => $order1->courier_id,
                'tracking_number' => $order1->tracking_number,
                'note' => 'Courier booked and dispatched.',
            ], $businessAdmin);

            $orderService->create($business, [
                'customer_id' => $customers['Sana Ahmed']->id,
                'order_date' => now()->subDay()->toDateString(),
                'discount' => 0,
                'delivery_charges' => 200,
                'paid_amount' => 2200,
                'payment_method' => 'Bank Transfer',
                'order_status' => 'Delivered',
                'shipping_city' => 'Lahore',
                'shipping_address' => 'Johar Town, Lahore',
                'items' => [
                    ['product_id' => $products['BTE-002']->id, 'quantity' => 1, 'price' => 2200],
                ],
            ], $businessAdmin);

            $cancelledOrder = $orderService->create($business, [
                'customer_id' => $customers['Ali Raza']->id,
                'order_date' => now()->toDateString(),
                'discount' => 0,
                'delivery_charges' => 150,
                'paid_amount' => 0,
                'payment_method' => 'COD',
                'order_status' => 'Confirmed',
                'shipping_city' => 'Karachi',
                'shipping_address' => 'Gulshan-e-Iqbal, Karachi',
                'items' => [
                    ['product_id' => $products['VCS-003']->id, 'quantity' => 2, 'price' => 1150],
                ],
            ], $businessAdmin);

            $orderService->updateStatus($cancelledOrder, [
                'order_status' => 'Cancelled',
                'note' => 'Customer changed mind before dispatch.',
            ], $businessAdmin);
        }

        StockAdjustment::firstOrCreate(
            ['business_id' => $business->id, 'product_id' => $products['PLS-001']->id, 'adjustment_type' => 'damage'],
            [
                'quantity' => 1,
                'reason' => 'Minor stitching defect.',
                'created_by' => $businessAdmin->id,
                'adjusted_at' => now()->subDays(1),
            ]
        );

        WhatsAppIncomingMessage::firstOrCreate(
            ['business_id' => $business->id, 'from_number' => $customers['Ali Raza']->whatsapp_number],
            [
                'customer_id' => $customers['Ali Raza']->id,
                'message_type' => 'text',
                'message_body' => 'Assalam o Alaikum, please share tracking update.',
                'received_at' => now()->subHours(4),
            ]
        );

        SubscriptionPayment::firstOrCreate(
            ['business_id' => $business->id, 'transaction_id' => 'SUBPAY-001'],
            [
                'plan_id' => \App\Models\Plan::where('slug', 'premium')->value('id'),
                'amount' => 6000,
                'payment_method' => 'Bank Transfer',
                'status' => 'approved',
                'approved_by' => User::where('email', 'admin@example.com')->value('id'),
                'approved_at' => now()->subDays(5),
                'notes' => 'Manual approval for demo subscription payment.',
            ]
        );
    }
}
