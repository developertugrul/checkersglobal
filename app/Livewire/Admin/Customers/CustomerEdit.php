<?php

namespace App\Livewire\Admin\Customers;

use App\Services\Customers\CustomerService;
use App\Services\Users\UserService;
use App\Services\Agencies\AgencyService;
use Livewire\Component;

class CustomerEdit extends Component
{
    public $customerId;
    public $customer;

    public $name = '';
    public $email = '';
    public $phone = '';
    public $userId = '';
    public $agencyId = '';
    public $customerType = 'individual';
    public $companyName = '';
    public $taxNumber = '';
    public $taxOffice = '';
    public $nationality = '';
    public $passportNumber = '';
    public $passportIssueDate = '';
    public $passportExpiryDate = '';
    public $birthDate = '';
    public $visaType = '';
    public $visaIssueDate = '';
    public $visaExpiryDate = '';
    public $addressLine1 = '';
    public $addressLine2 = '';
    public $zipCode = '';
    public $emergencyContact = '';
    public $notes = '';
    public $isActive = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'userId' => 'nullable|exists:users,id',
        'agencyId' => 'nullable|exists:agencies,id',
        'customerType' => 'required|in:individual,corporate',
        'companyName' => 'nullable|string|max:255',
        'taxNumber' => 'nullable|string|max:50',
        'taxOffice' => 'nullable|string|max:100',
        'nationality' => 'nullable|string|max:100',
        'passportNumber' => 'nullable|string|max:50',
        'passportIssueDate' => 'nullable|date',
        'passportExpiryDate' => 'nullable|date|after:passportIssueDate',
        'birthDate' => 'nullable|date|before:today',
        'visaType' => 'nullable|string|max:50',
        'visaIssueDate' => 'nullable|date',
        'visaExpiryDate' => 'nullable|date|after:visaIssueDate',
        'addressLine1' => 'nullable|string|max:255',
        'addressLine2' => 'nullable|string|max:255',
        'zipCode' => 'nullable|string|max:20',
        'emergencyContact' => 'nullable|string|max:255',
        'notes' => 'nullable|string',
        'isActive' => 'boolean',
    ];

    protected $messages = [
        'name.required' => 'The customer name is required.',
        'email.required' => 'The email address is required.',
        'email.email' => 'Please enter a valid email address.',
        'phone.required' => 'The phone number is required.',
        'customerType.required' => 'Please select a customer type.',
        'customerType.in' => 'Please select a valid customer type.',
        'passportExpiryDate.after' => 'Passport expiry date must be after issue date.',
        'birthDate.before' => 'Birth date must be in the past.',
        'visaExpiryDate.after' => 'Visa expiry date must be after issue date.',
    ];

    public function mount($id)
    {
        $this->customerId = $id;
        $this->loadCustomer();
    }

    public function loadCustomer()
    {
        $customerService = app(CustomerService::class);
        $this->customer = $customerService->getCustomerById($this->customerId);

        if (!$this->customer) {
            session()->flash('error', __('customers.Customer not found.'));
            return redirect()->route('admin.customers.index');
        }

        $this->name = $this->customer->name;
        $this->email = $this->customer->email;
        $this->phone = $this->customer->phone;
        $this->userId = $this->customer->user_id;
        $this->agencyId = $this->customer->agency_id;
        $this->customerType = $this->customer->customer_type;
        $this->companyName = $this->customer->company_name;
        $this->taxNumber = $this->customer->tax_number;
        $this->taxOffice = $this->customer->tax_office;
        $this->nationality = $this->customer->nationality;
        $this->passportNumber = $this->customer->passport_number;
        $this->passportIssueDate = $this->customer->passport_issue_date;
        $this->passportExpiryDate = $this->customer->passport_expiry_date;
        $this->birthDate = $this->customer->birth_date;
        $this->visaType = $this->customer->visa_type;
        $this->visaIssueDate = $this->customer->visa_issue_date;
        $this->visaExpiryDate = $this->customer->visa_expiry_date;
        $this->addressLine1 = $this->customer->address_line_1;
        $this->addressLine2 = $this->customer->address_line_2;
        $this->zipCode = $this->customer->zip_code;
        $this->emergencyContact = $this->customer->emergency_contact;
        $this->notes = $this->customer->notes;
        $this->isActive = $this->customer->active;
    }

    public function updateCustomer()
    {
        $this->validate();

        try {
            $customerService = app(CustomerService::class);

            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'user_id' => $this->userId ?: null,
                'agency_id' => $this->agencyId ?: null,
                'customer_type' => $this->customerType,
                'company_name' => $this->companyName ?: null,
                'tax_number' => $this->taxNumber ?: null,
                'tax_office' => $this->taxOffice ?: null,
                'nationality' => $this->nationality ?: null,
                'passport_number' => $this->passportNumber ?: null,
                'passport_issue_date' => $this->passportIssueDate ?: null,
                'passport_expiry_date' => $this->passportExpiryDate ?: null,
                'birth_date' => $this->birthDate ?: null,
                'visa_type' => $this->visaType ?: null,
                'visa_issue_date' => $this->visaIssueDate ?: null,
                'visa_expiry_date' => $this->visaExpiryDate ?: null,
                'address_line_1' => $this->addressLine1 ?: null,
                'address_line_2' => $this->addressLine2 ?: null,
                'zip_code' => $this->zipCode ?: null,
                'emergency_contact' => $this->emergencyContact ?: null,
                'notes' => $this->notes ?: null,
                'active' => $this->isActive,
            ];

            $customerService->updateCustomer($this->customerId, $data);

            session()->flash('success', __('customers.Customer updated successfully.'));
            return redirect()->route('admin.customers.index');

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $userService = app(UserService::class);
        $agencyService = app(AgencyService::class);

        $users = $userService->getUsers(['user_type' => 'customer'], '', 'name', 'asc', 100);
        $agencies = $agencyService->getActiveAgencies();

        return view('livewire.admin.customers.customer-edit', [
            'users' => $users,
            'agencies' => $agencies,
        ]);
    }
}
