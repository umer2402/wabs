<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\Tag;
use App\Models\User;
use App\Models\WhatsAppApiSetting;
use Illuminate\Database\Seeder;

class BusinessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $business = Business::updateOrCreate(
            ['email' => 'business@example.com'],
            [
                'business_name' => 'Softobook Seller Hub',
                'owner_name' => 'Muhammad Bilal',
                'phone' => '03001234567',
                'whatsapp_number' => '03001234567',
                'address' => 'Shop 12, Main Market, Lahore',
                'city' => 'Lahore',
                'currency' => 'Rs.',
                'timezone' => 'Asia/Karachi',
                'status' => 'active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'business_id' => $business->id,
                'name' => 'Super Admin',
                'phone' => '03001112222',
                'role' => 'super_admin',
                'status' => 'active',
                'password' => 'password',
            ]
        );

        User::updateOrCreate(
            ['email' => 'owner@example.com'],
            [
                'business_id' => $business->id,
                'name' => 'Business Admin',
                'phone' => '03001110000',
                'role' => 'business_admin',
                'status' => 'active',
                'password' => 'password',
            ]
        );

        User::updateOrCreate(
            ['email' => 'sales@example.com'],
            [
                'business_id' => $business->id,
                'name' => 'Sales Staff',
                'phone' => '03003334444',
                'role' => 'sales_staff',
                'status' => 'active',
                'password' => 'password',
            ]
        );

        User::updateOrCreate(
            ['email' => 'packing@example.com'],
            [
                'business_id' => $business->id,
                'name' => 'Packing Staff',
                'phone' => '03005556666',
                'role' => 'packing_staff',
                'status' => 'active',
                'password' => 'password',
            ]
        );

        User::updateOrCreate(
            ['email' => 'viewer@example.com'],
            [
                'business_id' => $business->id,
                'name' => 'Viewer',
                'phone' => '03007778888',
                'role' => 'viewer',
                'status' => 'active',
                'password' => 'password',
            ]
        );

        $premiumPlan = \App\Models\Plan::where('slug', 'premium')->firstOrFail();

        Subscription::updateOrCreate(
            [
                'business_id' => $business->id,
                'plan_id' => $premiumPlan->id,
            ],
            [
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->addMonths(6)->endOfMonth()->toDateString(),
                'billing_cycle' => 'monthly',
                'status' => 'active',
                'activated_by' => User::where('email', 'admin@example.com')->value('id'),
                'notes' => 'Seeded premium plan for demo.',
            ]
        );

        Setting::updateOrCreate(
            ['business_id' => $business->id],
            [
                'default_currency' => 'Rs.',
                'default_order_status' => 'New',
                'invoice_footer_text' => 'Thank you for shopping with Softobook Seller Hub.',
            ]
        );

        WhatsAppApiSetting::updateOrCreate(
            ['business_id' => $business->id],
            [
                'api_status' => 'inactive',
                'webhook_verify_token' => 'verify-demo-token',
            ]
        );

        foreach (config('womt.customer_tags') as $tagName) {
            Tag::updateOrCreate(
                [
                    'business_id' => $business->id,
                    'slug' => str($tagName)->slug('_')->value(),
                ],
                [
                    'name' => $tagName,
                    'type' => 'customer',
                    'status' => 'active',
                ]
            );
        }
    }
}
