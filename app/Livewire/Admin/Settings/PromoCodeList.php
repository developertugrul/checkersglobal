<?php

namespace App\Livewire\Admin\Settings;

use App\Services\Settings\PromoCodeService;
use Livewire\Component;
use Livewire\WithPagination;

class PromoCodeList extends Component
{
    use WithPagination;

    public $search = '';
    public $isActive = '';
    public $isSingleUse = '';
    public $discountType = '';
    public $validityPeriod = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $totalPromoCodes = 0;
    public $activePromoCodes = 0;
    public $singleUsePromoCodes = 0;
    public $expiredPromoCodes = 0;
    public $highUsagePromoCodes = 0;

    protected $queryString = [
        'search' => ['except' => ''],
        'isActive' => ['except' => ''],
        'isSingleUse' => ['except' => ''],
        'discountType' => ['except' => ''],
        'validityPeriod' => ['except' => ''],
    ];

    public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $stats = app(PromoCodeService::class)->getPromoCodeStats();
        $this->totalPromoCodes = $stats['total_promo_codes'];
        $this->activePromoCodes = $stats['active_promo_codes'];
        $this->singleUsePromoCodes = $stats['single_use_promo_codes'];
        $this->expiredPromoCodes = $stats['expired_promo_codes'];
        $this->highUsagePromoCodes = $stats['high_usage_promo_codes'];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingIsActive()
    {
        $this->resetPage();
    }

    public function updatingIsSingleUse()
    {
        $this->resetPage();
    }

    public function updatingDiscountType()
    {
        $this->resetPage();
    }

    public function updatingValidityPeriod()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function deletePromoCode($id)
    {
        $promoCodeService = app(PromoCodeService::class);
        $promoCodeService->deletePromoCode($id);

        $this->loadStats();
        session()->flash('message', __('promo_codes.Promo code deleted successfully.'));
    }

    public function togglePromoCodeStatus($id)
    {
        $promoCodeService = app(PromoCodeService::class);
        $promoCodeService->togglePromoCodeStatus($id);

        $this->loadStats();
        session()->flash('message', __('promo_codes.Promo code status updated successfully.'));
    }

    public function render()
    {
        $promoCodeService = app(PromoCodeService::class);

        $filters = [
            'is_active' => $this->isActive !== '' ? (bool) $this->isActive : null,
            'is_single_use' => $this->isSingleUse !== '' ? (bool) $this->isSingleUse : null,
            'discount_type' => $this->discountType ?: null,
            'validity_period' => $this->validityPeriod ?: null,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        $promoCodes = $this->search
            ? $promoCodeService->searchPromoCodes($this->search, $filters)
            : $promoCodeService->getPromoCodes($filters);

        return view('livewire.admin.settings.promo-code-list', [
            'promoCodes' => $promoCodes,
        ]);
    }
}
