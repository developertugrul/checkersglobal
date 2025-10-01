<?php

namespace App\Livewire\Admin\TaxiProviders;

use App\Services\Taxi\TaxiProviderService;
use App\Services\Users\UserService;
use App\Services\Agencies\AgencyService;
use Livewire\Component;

class TaxiProviderEdit extends Component
{
    public $taxiProviderId;
    public $taxiProvider;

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
        'uniqueReferrerCode' => 'nullable|string|max:50',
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

    public function mount($id)
    {
        $this->taxiProviderId = $id;
        $this->loadTaxiProvider();
    }

    public function loadTaxiProvider()
    {
        $taxiProviderService = app(TaxiProviderService::class);
        $this->taxiProvider = $taxiProviderService->getTaxiProviderById($this->taxiProviderId);

        if (!$this->taxiProvider) {
            session()->flash('error', __('taxi_providers.Taxi provider not found.'));
            return redirect()->route('admin.taxi-providers.index');
        }

        $this->name = $this->taxiProvider->name;
        $this->ownerId = $this->taxiProvider->owner_id;
        $this->referrerId = $this->taxiProvider->referrer_id;
        $this->uniqueReferrerCode = $this->taxiProvider->unique_referrer_code;
        $this->isActive = $this->taxiProvider->is_active;
        $this->isApproved = $this->taxiProvider->is_approved;
    }

    public function updatedUniqueReferrerCode()
    {
        if ($this->uniqueReferrerCode) {
            $this->validate([
                'uniqueReferrerCode' => 'unique:taxi_providers,unique_referrer_code,' . $this->taxiProviderId,
            ]);
        }
    }

    public function updateTaxiProvider()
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

            $taxiProviderService->updateTaxiProvider($this->taxiProviderId, $data);

            session()->flash('success', __('taxi_providers.Taxi provider updated successfully.'));
            return redirect()->route('admin.taxi-providers.index');

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $userService = app(UserService::class);
        $agencyService = app(AgencyService::class);

        $owners = $userService->getUsers(['user_type' => 'provider'], '', 'name', 'asc', 100);
        $referrers = $agencyService->getActiveAgencies();

        return view('livewire.admin.taxi-providers.taxi-provider-edit', [
            'owners' => $owners,
            'referrers' => $referrers,
        ]);
    }
}
