<?php

namespace App\Livewire\Admin\Agencies;

use App\Services\Agencies\AgencyService;
use App\Services\Users\UserService;
use Livewire\Component;

class AgencyCreate extends Component
{
    public $name = '';
    public $ownerId = '';
    public $referrerId = '';
    public $uniqueReferrerCode = '';
    public $commissionRate = 0;
    public $isActive = true;
    public $isApproved = false;
    public $canBorrow = false;
    public $debtLimit = 0;
    public $currentDebt = 0;
    public $paymentPeriod = 30;

    protected $rules = [
        'name' => 'required|string|max:255',
        'ownerId' => 'required|exists:users,id',
        'referrerId' => 'nullable|exists:agencies,id',
        'uniqueReferrerCode' => 'nullable|string|max:50|unique:agencies,unique_referrer_code',
        'commissionRate' => 'required|numeric|min:0|max:100',
        'isActive' => 'boolean',
        'isApproved' => 'boolean',
        'canBorrow' => 'boolean',
        'debtLimit' => 'required|numeric|min:0',
        'currentDebt' => 'required|numeric|min:0',
        'paymentPeriod' => 'required|integer|min:1|max:365',
    ];

    protected $messages = [
        'name.required' => 'The agency name is required.',
        'name.max' => 'The agency name cannot exceed 255 characters.',
        'ownerId.required' => 'Please select an owner for this agency.',
        'ownerId.exists' => 'The selected owner does not exist.',
        'referrerId.exists' => 'The selected referrer agency does not exist.',
        'uniqueReferrerCode.unique' => 'This referrer code is already in use.',
        'commissionRate.required' => 'The commission rate is required.',
        'commissionRate.numeric' => 'The commission rate must be a number.',
        'commissionRate.min' => 'The commission rate cannot be negative.',
        'commissionRate.max' => 'The commission rate cannot exceed 100%.',
        'debtLimit.required' => 'The debt limit is required.',
        'debtLimit.numeric' => 'The debt limit must be a number.',
        'debtLimit.min' => 'The debt limit cannot be negative.',
        'currentDebt.required' => 'The current debt is required.',
        'currentDebt.numeric' => 'The current debt must be a number.',
        'currentDebt.min' => 'The current debt cannot be negative.',
        'paymentPeriod.required' => 'The payment period is required.',
        'paymentPeriod.integer' => 'The payment period must be a whole number.',
        'paymentPeriod.min' => 'The payment period must be at least 1 day.',
        'paymentPeriod.max' => 'The payment period cannot exceed 365 days.',
    ];

    public function saveAgency()
    {
        $this->validate();

        try {
            $agencyService = app(AgencyService::class);

            $data = [
                'name' => $this->name,
                'owner_id' => $this->ownerId,
                'referrer_id' => $this->referrerId ?: null,
                'unique_referrer_code' => $this->uniqueReferrerCode ?: null,
                'commission_rate' => $this->commissionRate,
                'is_active' => $this->isActive,
                'is_approved' => $this->isApproved,
                'can_borrow' => $this->canBorrow,
                'debt_limit' => $this->debtLimit,
                'current_debt' => $this->currentDebt,
                'payment_period' => $this->paymentPeriod,
            ];

            $agencyService->createAgency($data);

            session()->flash('success', __('agencies.Agency created successfully.'));
            return redirect()->route('admin.agencies.index');

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->reset([
            'name', 'ownerId', 'referrerId', 'uniqueReferrerCode',
            'commissionRate', 'isActive', 'isApproved', 'canBorrow',
            'debtLimit', 'currentDebt', 'paymentPeriod'
        ]);
        $this->resetValidation();
    }

    public function render()
    {
        $userService = app(UserService::class);
        $agencyService = app(AgencyService::class);

        $owners = $userService->getUsers(['user_type' => 'agency'], '', 'name', 'asc', 100);
        $referrers = $agencyService->getActiveAgencies();

        return view('livewire.admin.agencies.agency-create', [
            'owners' => $owners,
            'referrers' => $referrers,
        ]);
    }
}
