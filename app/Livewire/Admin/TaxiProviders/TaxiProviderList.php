<?php

namespace App\Livewire\Admin\TaxiProviders;

use App\Services\Taxi\TaxiProviderService;
use Livewire\Component;
use Livewire\WithPagination;

class TaxiProviderList extends Component
{
    use WithPagination;

    public $search = '';
    public $isActive = '';
    public $isApproved = '';
    public $perPage = 15;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'isActive' => ['except' => ''],
        'isApproved' => ['except' => ''],
        'perPage' => ['except' => 15],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    protected $listeners = ['refreshTaxiProviders' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingIsActive()
    {
        $this->resetPage();
    }

    public function updatingIsApproved()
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

    public function deleteTaxiProvider($id)
    {
        try {
            $taxiProviderService = app(TaxiProviderService::class);
            $taxiProviderService->deleteTaxiProvider($id);
            session()->flash('success', __('taxi_providers.Taxi provider deleted successfully.'));
            $this->dispatch('refreshTaxiProviders');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function toggleTaxiProviderStatus($id)
    {
        try {
            $taxiProviderService = app(TaxiProviderService::class);
            $taxiProviderService->toggleTaxiProviderStatus($id);
            session()->flash('success', __('taxi_providers.Taxi provider status updated successfully.'));
            $this->dispatch('refreshTaxiProviders');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function approveTaxiProvider($id)
    {
        try {
            $taxiProviderService = app(TaxiProviderService::class);
            $taxiProviderService->approveTaxiProvider($id);
            session()->flash('success', __('taxi_providers.Taxi provider approved successfully.'));
            $this->dispatch('refreshTaxiProviders');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $taxiProviderService = app(TaxiProviderService::class);

        $filters = [];
        if ($this->isActive !== '') {
            $filters['is_active'] = $this->isActive;
        }
        if ($this->isApproved !== '') {
            $filters['is_approved'] = $this->isApproved;
        }

        $taxiProviders = $taxiProviderService->getTaxiProviders(
            $filters,
            $this->search,
            $this->sortField,
            $this->sortDirection,
            $this->perPage
        );

        $stats = $taxiProviderService->getTaxiProviderStats();

        return view('livewire.admin.taxi-providers.taxi-provider-list', [
            'taxiProviders' => $taxiProviders,
            'stats' => $stats,
        ]);
    }
}
