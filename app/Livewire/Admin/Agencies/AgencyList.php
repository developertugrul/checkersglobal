<?php

namespace App\Livewire\Admin\Agencies;

use App\Services\Agencies\AgencyService;
use Livewire\Component;
use Livewire\WithPagination;

class AgencyList extends Component
{
    use WithPagination;

    public $search = '';
    public $isActive = '';
    public $isApproved = '';
    public $canBorrow = '';
    public $perPage = 15;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'isActive' => ['except' => ''],
        'isApproved' => ['except' => ''],
        'canBorrow' => ['except' => ''],
        'perPage' => ['except' => 15],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    protected $listeners = ['refreshAgencies' => '$refresh'];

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

    public function updatingCanBorrow()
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

    public function deleteAgency($id)
    {
        try {
            $agencyService = app(AgencyService::class);
            $agencyService->deleteAgency($id);
            session()->flash('success', __('agencies.Agency deleted successfully.'));
            $this->dispatch('refreshAgencies');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function toggleAgencyStatus($id)
    {
        try {
            $agencyService = app(AgencyService::class);
            $agencyService->toggleAgencyStatus($id);
            session()->flash('success', __('agencies.Agency status updated successfully.'));
            $this->dispatch('refreshAgencies');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function approveAgency($id)
    {
        try {
            $agencyService = app(AgencyService::class);
            $agencyService->approveAgency($id);
            session()->flash('success', __('agencies.Agency approved successfully.'));
            $this->dispatch('refreshAgencies');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $agencyService = app(AgencyService::class);

        $filters = [];
        if ($this->isActive !== '') {
            $filters['is_active'] = $this->isActive;
        }
        if ($this->isApproved !== '') {
            $filters['is_approved'] = $this->isApproved;
        }
        if ($this->canBorrow !== '') {
            $filters['can_borrow'] = $this->canBorrow;
        }

        $agencies = $agencyService->getAgencies(
            $filters,
            $this->search,
            $this->sortField,
            $this->sortDirection,
            $this->perPage
        );

        $stats = $agencyService->getAgencyStats();

        return view('livewire.admin.agencies.agency-list', [
            'agencies' => $agencies,
            'stats' => $stats,
        ]);
    }
}
