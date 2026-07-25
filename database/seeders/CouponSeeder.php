<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'WELCOME10',
                'type' => 'percentage',
                'value' => 10,
                'min_order_amount' => 30,
                'max_discount' => 25,
                'usage_limit' => 100,
                'usage_per_user' => 1,
                'description' => '10% off your first order!',
                'expires_at' => Carbon::now()->addMonths(3),
            ],
            [
                'code' => 'FLOWER20',
                'type' => 'percentage',
                'value' => 20,
                'min_order_amount' => 50,
                'max_discount' => 40,
                'usage_limit' => 50,
                'usage_per_user' => 1,
                'description' => '20% off on orders over $50',
                'expires_at' => Carbon::now()->addMonths(2),
            ],
            [
                'code' => 'SAVE5',
                'type' => 'fixed',
                'value' => 5,
                'min_order_amount' => 25,
                'usage_limit' => 200,
                'usage_per_user' => 2,
                'description' => '$5 off your order!',
                'expires_at' => Carbon::now()->addMonths(1),
            ],
            [
                'code' => 'FREESHIP',
                'type' => 'free_shipping',
                'value' => 0,
                'min_order_amount' => 40,
                'usage_limit' => 150,
                'usage_per_user' => 1,
                'description' => 'Free shipping on orders over $40',
                'expires_at' => Carbon::now()->addMonths(1),
            ],
            [
                'code' => 'SPRING25',
                'type' => 'percentage',
                'value' => 25,
                'min_order_amount' => 75,
                'max_discount' => 50,
                'usage_limit' => 30,
                'usage_per_user' => 1,
                'description' => 'Spring sale! 25% off orders over $75',
                'expires_at' => Carbon::now()->addDays(14),
            ],
            [
                'code' => 'LOYALTY15',
                'type' => 'percentage',
                'value' => 15,
                'min_order_amount' => 20,
                'max_discount' => 30,
                'usage_limit' => null,
                'usage_per_user' => null,
                'description' => '15% off for our loyal customers',
                'expires_at' => Carbon::now()->addMonths(6),
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::create($coupon);
        }

        $this->command->info('Coupons seeded successfully!');
    }
}
