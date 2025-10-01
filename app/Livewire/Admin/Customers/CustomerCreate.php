<?php

namespace App\Livewire\Admin\Customers;

use App\Services\Customers\CustomerService;
use App\Services\Users\UserService;
use App\Services\Agencies\AgencyService;
use Livewire\Component;

class CustomerCreate extends Component
{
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

    public function saveCustomer()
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

            $customerService->createCustomer($data);

            session()->flash('success', __('customers.Customer created successfully.'));
            return redirect()->route('admin.customers.index');

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->reset([
            'name', 'email', 'phone', 'userId', 'agencyId', 'customerType',
            'companyName', 'taxNumber', 'taxOffice', 'nationality',
            'passportNumber', 'passportIssueDate', 'passportExpiryDate',
            'birthDate', 'visaType', 'visaIssueDate', 'visaExpiryDate',
            'addressLine1', 'addressLine2', 'zipCode', 'emergencyContact',
            'notes', 'isActive'
        ]);
        $this->resetValidation();
    }

    public function render()
    {
        $userService = app(UserService::class);
        $agencyService = app(AgencyService::class);

        $users = $userService->getUsers(['user_type' => 'customer'], '', 'name', 'asc', 100);
        $agencies = $agencyService->getActiveAgencies();

        return view('livewire.admin.customers.customer-create', [
            'users' => $users,
            'agencies' => $agencies,
        ]);
    }
}
