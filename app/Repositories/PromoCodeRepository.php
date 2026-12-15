<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\PromoCode;

class PromoCodeRepository
{
    public function findByCode(string $code): ?PromoCode
    {
        return PromoCode::query()
            ->where('code', strtoupper(trim($code)))
            ->first();
    }

    public function findByCodeForUpdate(string $code): ?PromoCode
    {
        return PromoCode::query()
            ->where('code', strtoupper(trim($code)))
            ->lockForUpdate()
            ->first();
    }

    public function incrementUsedCount(PromoCode $promoCode): void
    {
        $promoCode->increment('used_count');
    }
}

