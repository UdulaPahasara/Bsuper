<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DeliverySlot;
use App\Models\PromoCode;
use Illuminate\Database\Seeder;

class DeliverySlotAndPromoSeeder extends Seeder
{
    public function run(): void
    {
        $dates = [
            now()->toDateString(),
            now()->addDay()->toDateString(),
            now()->addDays(2)->toDateString(),
        ];

        $windows = [
            ['09:00:00', '12:00:00', 20],
            ['13:00:00', '16:00:00', 25],
            ['17:00:00', '20:00:00', 15],
        ];

        foreach ($dates as $date) {
            foreach ($windows as [$start, $end, $capacity]) {
                DeliverySlot::query()->updateOrCreate(
                    [
                        'date' => $date,
                        'start_time' => $start,
                        'end_time' => $end,
                    ],
                    [
                        'max_capacity' => $capacity,
                        'is_active' => true,
                    ]
                );
            }
        }

        $promos = [
            [
                'code' => 'WELCOME10',
                'discount_type' => 'fixed',
                'discount_value' => 10.00,
                'min_order_amount' => 50.00,
                'max_discount_amount' => null,
                'usage_limit' => 100,
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'SAVE15',
                'discount_type' => 'percentage',
                'discount_value' => 15.00,
                'min_order_amount' => 30.00,
                'max_discount_amount' => 20.00,
                'usage_limit' => 200,
                'expires_at' => now()->addMonths(2),
                'is_active' => true,
            ],
            [
                'code' => 'FRESH5',
                'discount_type' => 'fixed',
                'discount_value' => 5.00,
                'min_order_amount' => 20.00,
                'max_discount_amount' => null,
                'usage_limit' => null,
                'expires_at' => null,
                'is_active' => true,
            ],
        ];

        foreach ($promos as $promo) {
            PromoCode::query()->updateOrCreate(
                ['code' => $promo['code']],
                $promo
            );
        }
    }
}

