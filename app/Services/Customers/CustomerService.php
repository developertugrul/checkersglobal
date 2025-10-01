<?php

namespace App\Services\Customers;

use App\Models\Customers\Customers;
use App\Repositories\Customers\CustomerRepository;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    protected $customerRepository;

    public function __construct(CustomerRepository $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function getCustomers($filters = [], $search = '', $sortField = 'created_at', $sortDirection = 'desc', $perPage = 15)
    {
        return $this->customerRepository->getCustomers($filters, $search, $sortField, $sortDirection, $perPage);
    }

    public function getCustomerById($id)
    {
        return $this->customerRepository->findById($id);
    }

    public function createCustomer($data)
    {
        // Set default values
        $data['active'] = $data['active'] ?? true;

        return $this->customerRepository->create($data);
    }

    public function updateCustomer($id, $data)
    {
        $customer = $this->customerRepository->findById($id);

        if (!$customer) {
            throw new \Exception('Customer not found');
        }

        return $this->customerRepository->update($id, $data);
    }

    public function deleteCustomer($id)
    {
        $customer = $this->customerRepository->findById($id);

        if (!$customer) {
            throw new \Exception('Customer not found');
        }

        // Check if customer has active reservations
        if ($customer->reservations()->where('status', '!=', 'cancelled')->count() > 0) {
            throw new \Exception('Cannot delete customer with active reservations');
        }

        return $this->customerRepository->delete($id);
    }

    public function toggleCustomerStatus($id)
    {
        $customer = $this->customerRepository->findById($id);

        if (!$customer) {
            throw new \Exception('Customer not found');
        }

        $customer->active = !$customer->active;
        $customer->save();

        return $customer;
    }

    public function getCustomerStats()
    {
        return [
            'total' => $this->customerRepository->count(),
            'active' => $this->customerRepository->count(['active' => true]),
            'inactive' => $this->customerRepository->count(['active' => false]),
            'individual' => $this->customerRepository->count(['customer_type' => 'individual']),
            'corporate' => $this->customerRepository->count(['customer_type' => 'corporate']),
        ];
    }

    public function searchCustomers($query)
    {
        return $this->customerRepository->searchCustomers($query);
    }

    public function getCustomersByAgency($agencyId)
    {
        return $this->customerRepository->getCustomersByAgency($agencyId);
    }

    public function getActiveCustomers()
    {
        return $this->customerRepository->getActiveCustomers();
    }

    public function getRecentCustomers($limit = 10)
    {
        return $this->customerRepository->getRecentCustomers($limit);
    }

    public function getCustomerWithRelations($id)
    {
        return $this->customerRepository->getCustomerWithRelations($id);
    }

    public function getCustomersByType($type)
    {
        return $this->customerRepository->getCustomersByType($type);
    }

    public function getCustomersWithExpiringDocuments()
    {
        return $this->customerRepository->getCustomersWithExpiringDocuments();
    }
}
