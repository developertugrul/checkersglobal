<?php

namespace App\Livewire\Admin\Agencies;

use App\Services\Agencies\AgencyService;
use App\Services\Users\UserService;
use Livewire\Component;

class AgencyEdit extends Component
{
    public $agencyId;
    public $agency;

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
        'uniqueReferrerCode' => 'nullable|string|max:50',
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

    public function mount($id)
    {
        $this->agencyId = $id;
        $this->loadAgency();
    }

    public function loadAgency()
    {
        $agencyService = app(AgencyService::class);
        $this->agency = $agencyService->getAgencyById($this->agencyId);

        if (!$this->agency) {
            session()->flash('error', __('agencies.Agency not found.'));
            return redirect()->route('admin.agencies.index');
        }

        $this->name = $this->agency->name;
        $this->ownerId = $this->agency->owner_id;
        $this->referrerId = $this->agency->referrer_id;
        $this->uniqueReferrerCode = $this->agency->unique_referrer_code;
        $this->commissionRate = $this->agency->commission_rate;
        $this->isActive = $this->agency->is_active;
        $this->isApproved = $this->agency->is_approved;
        $this->canBorrow = $this->agency->can_borrow;
        $this->debtLimit = $this->agency->debt_limit;
        $this->currentDebt = $this->agency->current_debt;
        $this->paymentPeriod = $this->agency->payment_period;
    }

    public function updatedUniqueReferrerCode()
    {
        if ($this->uniqueReferrerCode) {
            $this->validate([
                'uniqueReferrerCode' => 'unique:agencies,unique_referrer_code,' . $this->agencyId,
            ]);
        }
    }

    public function updateAgency()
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

            $agencyService->updateAgency($this->agencyId, $data);

            session()->flash('success', __('agencies.Agency updated successfully.'));
            return redirect()->route('admin.agencies.index');

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $userService = app(UserService::class);
        $agencyService = app(AgencyService::class);

        $owners = $userService->getUsers(['user_type' => 'agency'], '', 'name', 'asc', 100);
        $referrers = $agencyService->getActiveAgencies();

        return view('livewire.admin.agencies.agency-edit', [
            'owners' => $owners,
            'referrers' => $referrers,
        ]);
    }
}
