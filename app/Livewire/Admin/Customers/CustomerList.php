<?php

namespace App\Livewire\Admin\Customers;

use App\Services\Customers\CustomerService;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use WithPagination;

    public $search = '';
    public $isActive = '';
    public $customerType = '';
    public $perPage = 15;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'isActive' => ['except' => ''],
        'customerType' => ['except' => ''],
        'perPage' => ['except' => 15],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    protected $listeners = ['refreshCustomers' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingIsActive()
    {
        $this->resetPage();
    }

    public function updatingCustomerType()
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

    public function deleteCustomer($id)
    {
        try {
            $customerService = app(CustomerService::class);
            $customerService->deleteCustomer($id);
            session()->flash('success', __('customers.Customer deleted successfully.'));
            $this->dispatch('refreshCustomers');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function toggleCustomerStatus($id)
    {
        try {
            $customerService = app(CustomerService::class);
            $customerService->toggleCustomerStatus($id);
            session()->flash('success', __('customers.Customer status updated successfully.'));
            $this->dispatch('refreshCustomers');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $customerService = app(CustomerService::class);

        $filters = [];
        if ($this->isActive !== '') {
            $filters['active'] = $this->isActive;
        }
        if ($this->customerType !== '') {
            $filters['customer_type'] = $this->customerType;
        }

        $customers = $customerService->getCustomers(
            $filters,
            $this->search,
            $this->sortField,
            $this->sortDirection,
            $this->perPage
        );

        $stats = $customerService->getCustomerStats();

        return view('livewire.admin.customers.customer-list', [
            'customers' => $customers,
            'stats' => $stats,
        ]);
    }
}
