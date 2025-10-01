<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Settings\PromoCode;
use App\Services\Settings\PromoCodeService;
use App\Services\Users\UserService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PromoCodeEdit extends Component
{
    public $promoCodeId;
    public $promoCode;

    public $userId = '';
    public $code = '';
    public $description = '';
    public $discountAmount = '';
    public $discountPercentage = '';
    public $validFrom = '';
    public $validUntil = '';
    public $isActive = true;
    public $isSingleUse = false;
    public $usageLimit = '';

    public $users = [];

    protected $rules = [
        'userId' => 'nullable|exists:users,id',
        'code' => 'required|string|max:50', // Unique rule added in update method
        'description' => 'nullable|string|max:255',
        'discountAmount' => 'nullable|numeric|min:0',
        'discountPercentage' => 'nullable|numeric|min:0|max:100',
        'validFrom' => 'nullable|date',
        'validUntil' => 'nullable|date|after:validFrom',
        'isActive' => 'boolean',
        'isSingleUse' => 'boolean',
        'usageLimit' => 'nullable|integer|min:1',
    ];

    protected $messages = [
        'userId.exists' => 'The selected user does not exist.',
        'code.required' => 'Promo code is required.',
        'code.unique' => 'This promo code is already in use.',
        'discountAmount.numeric' => 'Discount amount must be a number.',
        'discountAmount.min' => 'Discount amount cannot be negative.',
        'discountPercentage.numeric' => 'Discount percentage must be a number.',
        'discountPercentage.min' => 'Discount percentage cannot be negative.',
        'discountPercentage.max' => 'Discount percentage cannot exceed 100%.',
        'validFrom.date' => 'Valid from must be a valid date.',
        'validUntil.date' => 'Valid until must be a valid date.',
        'validUntil.after' => 'Valid until must be after valid from.',
        'usageLimit.integer' => 'Usage limit must be a number.',
        'usageLimit.min' => 'Usage limit must be at least 1.',
    ];

    public function mount($id)
    {
        $this->promoCodeId = $id;
        $this->loadPromoCode();
        $this->loadRelatedData();
    }

    public function loadPromoCode()
    {
        $promoCodeService = app(PromoCodeService::class);
        $this->promoCode = $promoCodeService->getPromoCodeById($this->promoCodeId);

        if (!$this->promoCode) {
            return;
        }

        $this->userId = $this->promoCode->user_id;
        $this->code = $this->promoCode->code;
        $this->description = $this->promoCode->description;
        $this->discountAmount = $this->promoCode->discount_amount;
        $this->discountPercentage = $this->promoCode->discount_percentage;
        $this->validFrom = $this->promoCode->valid_from ? $this->promoCode->valid_from->format('Y-m-d') : '';
        $this->validUntil = $this->promoCode->valid_until ? $this->promoCode->valid_until->format('Y-m-d') : '';
        $this->isActive = $this->promoCode->is_active;
        $this->isSingleUse = $this->promoCode->is_single_use;
        $this->usageLimit = $this->promoCode->usage_limit;
    }

    public function loadRelatedData()
    {
        $userService = app(UserService::class);
        $this->users = $userService->getUsers()->items();
    }

    public function updatePromoCode()
    {
        $this->validate();

        // Add unique validation for code excluding current promo code
        $this->validate([
            'code' => 'unique:promo_codes,code,' . $this->promoCodeId,
        ], [
            'code.unique' => 'This promo code is already in use.',
        ]);

        // Ensure at least one discount type is provided
        if (empty($this->discountAmount) && empty($this->discountPercentage)) {
            session()->flash('error', 'Please provide either a discount amount or percentage.');
            return;
        }

        $promoCodeService = app(PromoCodeService::class);

        $data = [
            'user_id' => $this->userId ?: null,
            'code' => strtoupper($this->code),
            'description' => $this->description ?: null,
            'discount_amount' => $this->discountAmount ?: 0,
            'discount_percentage' => $this->discountPercentage ?: 0,
            'valid_from' => $this->validFrom ?: null,
            'valid_until' => $this->validUntil ?: null,
            'is_active' => $this->isActive,
            'is_single_use' => $this->isSingleUse,
            'usage_limit' => $this->usageLimit ?: null,
            'updated_by' => Auth::id(),
        ];

        $promoCodeService->updatePromoCode($this->promoCodeId, $data);

        session()->flash('message', __('promo_codes.Promo code updated successfully.'));

        return redirect()->route('admin.settings.promo-codes.index');
    }

    public function render()
    {
        return view('livewire.admin.settings.promo-code-edit');
    }
}
