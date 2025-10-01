<?php

namespace App\Livewire\Admin\TaxiProviders;

use App\Services\Taxi\TaxiProviderService;
use App\Services\Users\UserService;
use App\Services\Agencies\AgencyService;
use Livewire\Component;

class TaxiProviderCreate extends Component
{
    public $name = '';
    public $ownerId = '';
    public $referrerId = '';
    public $uniqueReferrerCode = '';
    public $isActive = true;
    public $isApproved = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'ownerId' => 'required|exists:users,id',
        'referrerId' => 'nullable|exists:agencies,id',
        'uniqueReferrerCode' => 'nullable|string|max:50|unique:taxi_providers,unique_referrer_code',
        'isActive' => 'boolean',
        'isApproved' => 'boolean',
    ];

    protected $messages = [
        'name.required' => 'The taxi provider name is required.',
        'name.max' => 'The taxi provider name cannot exceed 255 characters.',
        'ownerId.required' => 'Please select an owner for this taxi provider.',
        'ownerId.exists' => 'The selected owner does not exist.',
        'referrerId.exists' => 'The selected referrer agency does not exist.',
        'uniqueReferrerCode.unique' => 'This referrer code is already in use.',
    ];

    public function saveTaxiProvider()
    {
        $this->validate();

        try {
            $taxiProviderService = app(TaxiProviderService::class);

            $data = [
                'name' => $this->name,
                'owner_id' => $this->ownerId,
                'referrer_id' => $this->referrerId ?: null,
                'unique_referrer_code' => $this->uniqueReferrerCode ?: null,
                'is_active' => $this->isActive,
                'is_approved' => $this->isApproved,
            ];

            $taxiProviderService->createTaxiProvider($data);

            session()->flash('success', __('taxi_providers.Taxi provider created successfully.'));
            return redirect()->route('admin.taxi-providers.index');

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->reset([
            'name', 'ownerId', 'referrerId', 'uniqueReferrerCode',
            'isActive', 'isApproved'
        ]);
        $this->resetValidation();
    }

    public function render()
    {
        $userService = app(UserService::class);
        $agencyService = app(AgencyService::class);

        $owners = $userService->getUsers(['user_type' => 'provider'], '', 'name', 'asc', 100);
        $referrers = $agencyService->getActiveAgencies();

        return view('livewire.admin.taxi-providers.taxi-provider-create', [
            'owners' => $owners,
            'referrers' => $referrers,
        ]);
    }
}
