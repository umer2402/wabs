<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'plan_name' => 'Basic',
                'slug' => 'basic',
                'monthly_price' => 1500,
                'yearly_price' => 15000,
                'order_limit' => 300,
                'product_limit' => 100,
                'user_limit' => 2,
                'whatsapp_message_limit' => 300,
                'status' => 'active',
            ],
            [
                'plan_name' => 'Standard',
                'slug' => 'standard',
                'monthly_price' => 3000,
                'yearly_price' => 30000,
                'order_limit' => 1500,
                'product_limit' => 1000,
                'user_limit' => 5,
                'whatsapp_message_limit' => 1500,
                'status' => 'active',
            ],
            [
                'plan_name' => 'Premium',
                'slug' => 'premium',
                'monthly_price' => 6000,
                'yearly_price' => 60000,
                'order_limit' => null,
                'product_limit' => null,
                'user_limit' => 15,
                'whatsapp_message_limit' => null,
                'status' => 'active',
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }

        foreach (config('womt.payment_methods') as $method) {
            PaymentMethod::updateOrCreate(
                ['business_id' => null, 'code' => str($method)->slug('_')->value()],
                [
                    'name' => $method,
                    'type' => 'manual',
                    'status' => 'active',
                ]
            );
        }
    }
}
