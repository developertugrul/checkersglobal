<?php

namespace App\Livewire\Admin\Settings;

use App\Services\Settings\PromoCodeService;
use App\Services\Users\UserService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PromoCodeCreate extends Component
{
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
        'code' => 'required|string|max:50|unique:promo_codes,code',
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

    public function mount()
    {
        $this->loadRelatedData();
    }

    public function loadRelatedData()
    {
        $userService = app(UserService::class);
        $this->users = $userService->getUsers()->items();
    }

    public function savePromoCode()
    {
        $this->validate();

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
            'total_used' => 0,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ];

        $promoCodeService->createPromoCode($data);

        session()->flash('message', __('promo_codes.Promo code created successfully.'));

        return redirect()->route('admin.settings.promo-codes.index');
    }

    public function resetForm()
    {
        $this->reset([
            'userId', 'code', 'description', 'discountAmount', 'discountPercentage',
            'validFrom', 'validUntil', 'isActive', 'isSingleUse', 'usageLimit'
        ]);
    }

    public function render()
    {
        return view('livewire.admin.settings.promo-code-create');
    }
}
