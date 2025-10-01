<?php

namespace App\Repositories\Settings;

use App\Models\Settings\PromoCode;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PromoCodeRepository
{
    /**
     * Get all promo codes with filters
     */
    public function getPromoCodes(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = PromoCode::with(['owner', 'creator', 'updater']);

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['is_single_use'])) {
            $query->where('is_single_use', $filters['is_single_use']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        if (isset($filters['discount_type'])) {
            if ($filters['discount_type'] === 'amount') {
                $query->where('discount_amount', '>', 0);
            } elseif ($filters['discount_type'] === 'percentage') {
                $query->where('discount_percentage', '>', 0);
            }
        }

        if (isset($filters['validity_period'])) {
            $now = now();
            if ($filters['validity_period'] === 'active') {
                $query->where(function ($q) use ($now) {
                    $q->whereNull('valid_from')->orWhere('valid_from', '<=', $now);
                })->where(function ($q) use ($now) {
                    $q->whereNull('valid_until')->orWhere('valid_until', '>=', $now);
                });
            } elseif ($filters['validity_period'] === 'expired') {
                $query->where('valid_until', '<', $now);
            } elseif ($filters['validity_period'] === 'future') {
                $query->where('valid_from', '>', $now);
            }
        }

        // Apply sorting
        $sortField = $filters['sort_field'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Find promo code by ID
     */
    public function findById(int $id): ?PromoCode
    {
        return PromoCode::with(['owner', 'creator', 'updater'])->find($id);
    }

    /**
     * Create new promo code
     */
    public function create(array $data): PromoCode
    {
        return PromoCode::create($data);
    }

    /**
     * Update promo code
     */
    public function update(int $id, array $data): bool
    {
        $promoCode = PromoCode::find($id);
        if (!$promoCode) {
            return false;
        }

        return $promoCode->update($data);
    }

    /**
     * Delete promo code
     */
    public function delete(int $id): bool
    {
        $promoCode = PromoCode::find($id);
        if (!$promoCode) {
            return false;
        }

        return $promoCode->delete();
    }

    /**
     * Get promo code statistics
     */
    public function getPromoCodeStats(): array
    {
        $totalPromoCodes = PromoCode::count();
        $activePromoCodes = PromoCode::where('is_active', true)->count();
        $singleUsePromoCodes = PromoCode::where('is_single_use', true)->count();
        $expiredPromoCodes = PromoCode::where('valid_until', '<', now())->count();
        $highUsagePromoCodes = PromoCode::where('total_used', '>=', 10)->count();

        return [
            'total_promo_codes' => $totalPromoCodes,
            'active_promo_codes' => $activePromoCodes,
            'single_use_promo_codes' => $singleUsePromoCodes,
            'expired_promo_codes' => $expiredPromoCodes,
            'high_usage_promo_codes' => $highUsagePromoCodes,
        ];
    }

    /**
     * Search promo codes
     */
    public function searchPromoCodes(string $query, array $filters = []): LengthAwarePaginator
    {
        $searchQuery = PromoCode::with(['owner', 'creator'])
            ->where(function ($q) use ($query) {
                $q->where('code', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%');
            });

        // Apply additional filters
        if (isset($filters['is_active'])) {
            $searchQuery->where('is_active', $filters['is_active']);
        }

        if (isset($filters['is_single_use'])) {
            $searchQuery->where('is_single_use', $filters['is_single_use']);
        }

        return $searchQuery->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get active promo codes
     */
    public function getActivePromoCodes(): Collection
    {
        return PromoCode::with(['owner', 'creator'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get promo codes by user
     */
    public function getPromoCodesByUser(int $userId): Collection
    {
        return PromoCode::with(['creator', 'updater'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get promo codes by creator
     */
    public function getPromoCodesByCreator(int $userId): Collection
    {
        return PromoCode::with(['owner', 'updater'])
            ->where('created_by', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get promo codes by updater
     */
    public function getPromoCodesByUpdater(int $userId): Collection
    {
        return PromoCode::with(['owner', 'creator'])
            ->where('updated_by', $userId)
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    /**
     * Get promo codes with high usage
     */
    public function getPromoCodesWithHighUsage(int $threshold = 10): Collection
    {
        return PromoCode::with(['owner', 'creator'])
            ->where('total_used', '>=', $threshold)
            ->orderBy('total_used', 'desc')
            ->get();
    }

    /**
     * Get promo codes by discount type
     */
    public function getPromoCodesByDiscountType(string $type): Collection
    {
        $query = PromoCode::with(['owner', 'creator']);

        if ($type === 'amount') {
            $query->where('discount_amount', '>', 0);
        } elseif ($type === 'percentage') {
            $query->where('discount_percentage', '>', 0);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get promo codes by validity period
     */
    public function getPromoCodesByValidityPeriod(string $period): Collection
    {
        $query = PromoCode::with(['owner', 'creator']);
        $now = now();

        if ($period === 'active') {
            $query->where(function ($q) use ($now) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', $now);
            })->where(function ($q) use ($now) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', $now);
            });
        } elseif ($period === 'expired') {
            $query->where('valid_until', '<', $now);
        } elseif ($period === 'future') {
            $query->where('valid_from', '>', $now);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get promo codes expiring soon
     */
    public function getPromoCodesExpiringSoon(int $days = 30): Collection
    {
        $expiryDate = now()->addDays($days);

        return PromoCode::with(['owner', 'creator'])
            ->where('valid_until', '<=', $expiryDate)
            ->where('valid_until', '>=', now())
            ->orderBy('valid_until', 'asc')
            ->get();
    }

    /**
     * Get promo codes by usage limit
     */
    public function getPromoCodesByUsageLimit(int $limit): Collection
    {
        return PromoCode::with(['owner', 'creator'])
            ->where('usage_limit', $limit)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get promo codes with highest usage
     */
    public function getPromoCodesWithHighestUsage(int $limit = 10): Collection
    {
        return PromoCode::with(['owner', 'creator'])
            ->orderBy('total_used', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get promo codes by single use
     */
    public function getPromoCodesBySingleUse(bool $singleUse): Collection
    {
        return PromoCode::with(['owner', 'creator'])
            ->where('is_single_use', $singleUse)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get promo code by code
     */
    public function getPromoCodeByCode(string $code): ?PromoCode
    {
        return PromoCode::with(['owner', 'creator', 'updater'])
            ->where('code', $code)
            ->first();
    }

    /**
     * Get promo code with relations
     */
    public function getPromoCodeWithRelations(int $id): ?PromoCode
    {
        return PromoCode::with(['owner', 'creator', 'updater', 'reservations'])
            ->find($id);
    }

    /**
     * Get recent promo codes
     */
    public function getRecentPromoCodes(int $limit = 10): Collection
    {
        return PromoCode::with(['owner', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Count promo codes
     */
    public function count(): int
    {
        return PromoCode::count();
    }
}
