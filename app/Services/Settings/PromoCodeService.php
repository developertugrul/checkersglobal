<?php

namespace App\Services\Settings;

use App\Models\Settings\PromoCode;
use App\Repositories\Settings\PromoCodeRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PromoCodeService
{
    public function __construct(
        private PromoCodeRepository $promoCodeRepository
    ) {}

    /**
     * Get all promo codes with filters
     */
    public function getPromoCodes(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->promoCodeRepository->getPromoCodes($filters, $perPage);
    }

    /**
     * Get promo code by ID
     */
    public function getPromoCodeById(int $id): ?PromoCode
    {
        return $this->promoCodeRepository->findById($id);
    }

    /**
     * Create a new promo code
     */
    public function createPromoCode(array $data): PromoCode
    {
        return $this->promoCodeRepository->create($data);
    }

    /**
     * Update promo code
     */
    public function updatePromoCode(int $id, array $data): bool
    {
        return $this->promoCodeRepository->update($id, $data);
    }

    /**
     * Delete promo code
     */
    public function deletePromoCode(int $id): bool
    {
        return $this->promoCodeRepository->delete($id);
    }

    /**
     * Toggle promo code status
     */
    public function togglePromoCodeStatus(int $id): bool
    {
        $promoCode = $this->promoCodeRepository->findById($id);
        if (!$promoCode) {
            return false;
        }

        $promoCode->is_active = !$promoCode->is_active;
        return $promoCode->save();
    }

    /**
     * Get promo code statistics
     */
    public function getPromoCodeStats(): array
    {
        return $this->promoCodeRepository->getPromoCodeStats();
    }

    /**
     * Search promo codes
     */
    public function searchPromoCodes(string $query, array $filters = []): LengthAwarePaginator
    {
        return $this->promoCodeRepository->searchPromoCodes($query, $filters);
    }

    /**
     * Get active promo codes
     */
    public function getActivePromoCodes(): Collection
    {
        return $this->promoCodeRepository->getActivePromoCodes();
    }

    /**
     * Get promo codes by user
     */
    public function getPromoCodesByUser(int $userId): Collection
    {
        return $this->promoCodeRepository->getPromoCodesByUser($userId);
    }

    /**
     * Get promo codes by creator
     */
    public function getPromoCodesByCreator(int $userId): Collection
    {
        return $this->promoCodeRepository->getPromoCodesByCreator($userId);
    }

    /**
     * Get promo codes by updater
     */
    public function getPromoCodesByUpdater(int $userId): Collection
    {
        return $this->promoCodeRepository->getPromoCodesByUpdater($userId);
    }

    /**
     * Get promo codes with high usage
     */
    public function getPromoCodesWithHighUsage(int $threshold = 10): Collection
    {
        return $this->promoCodeRepository->getPromoCodesWithHighUsage($threshold);
    }

    /**
     * Get promo codes by discount type
     */
    public function getPromoCodesByDiscountType(string $type): Collection
    {
        return $this->promoCodeRepository->getPromoCodesByDiscountType($type);
    }

    /**
     * Get promo codes by validity period
     */
    public function getPromoCodesByValidityPeriod(string $period): Collection
    {
        return $this->promoCodeRepository->getPromoCodesByValidityPeriod($period);
    }

    /**
     * Get promo codes expiring soon
     */
    public function getPromoCodesExpiringSoon(int $days = 30): Collection
    {
        return $this->promoCodeRepository->getPromoCodesExpiringSoon($days);
    }

    /**
     * Get promo codes by usage limit
     */
    public function getPromoCodesByUsageLimit(int $limit): Collection
    {
        return $this->promoCodeRepository->getPromoCodesByUsageLimit($limit);
    }

    /**
     * Get promo codes with highest usage
     */
    public function getPromoCodesWithHighestUsage(int $limit = 10): Collection
    {
        return $this->promoCodeRepository->getPromoCodesWithHighestUsage($limit);
    }

    /**
     * Get promo codes by single use
     */
    public function getPromoCodesBySingleUse(bool $singleUse): Collection
    {
        return $this->promoCodeRepository->getPromoCodesBySingleUse($singleUse);
    }

    /**
     * Get promo codes by code
     */
    public function getPromoCodeByCode(string $code): ?PromoCode
    {
        return $this->promoCodeRepository->getPromoCodeByCode($code);
    }

    /**
     * Get promo codes with relations
     */
    public function getPromoCodeWithRelations(int $id): ?PromoCode
    {
        return $this->promoCodeRepository->getPromoCodeWithRelations($id);
    }

    /**
     * Get recent promo codes
     */
    public function getRecentPromoCodes(int $limit = 10): Collection
    {
        return $this->promoCodeRepository->getRecentPromoCodes($limit);
    }

    /**
     * Validate promo code
     */
    public function validatePromoCode(string $code, int $userId = null): array
    {
        $promoCode = $this->getPromoCodeByCode($code);

        if (!$promoCode) {
            return ['valid' => false, 'message' => 'Promo code not found.'];
        }

        if (!$promoCode->is_active) {
            return ['valid' => false, 'message' => 'Promo code is inactive.'];
        }

        if ($promoCode->valid_from && now()->lt($promoCode->valid_from)) {
            return ['valid' => false, 'message' => 'Promo code is not yet valid.'];
        }

        if ($promoCode->valid_until && now()->gt($promoCode->valid_until)) {
            return ['valid' => false, 'message' => 'Promo code has expired.'];
        }

        if ($promoCode->usage_limit && $promoCode->total_used >= $promoCode->usage_limit) {
            return ['valid' => false, 'message' => 'Promo code usage limit reached.'];
        }

        return ['valid' => true, 'promo_code' => $promoCode];
    }

    /**
     * Use promo code
     */
    public function usePromoCode(int $id): bool
    {
        $promoCode = $this->getPromoCodeById($id);
        if (!$promoCode) {
            return false;
        }

        $promoCode->total_used++;
        return $promoCode->save();
    }
}
