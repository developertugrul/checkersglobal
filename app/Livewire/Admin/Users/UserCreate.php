<?php

namespace App\Livewire\Admin\Users;

use App\Services\Users\UserService;
use Livewire\Component;

class UserCreate extends Component
{
    public $name = '';
    public $email = '';
    public $username = '';
    public $password = '';
    public $password_confirmation = '';
    public $userType = 'customer';
    public $isActive = true;
    public $isAdmin = false;
    public $agencyId = null;
    public $taxiProviderId = null;
    public $topUserId = null;

    public $isLoading = false;
    public $errorMessage = '';
    public $successMessage = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'username' => 'nullable|string|max:255|unique:users,username',
        'password' => 'required|string|min:8|confirmed',
        'userType' => 'required|in:admin,agency,provider,customer',
        'isActive' => 'boolean',
        'isAdmin' => 'boolean',
        'agencyId' => 'nullable|exists:agencies,id',
        'taxiProviderId' => 'nullable|exists:taxi_providers,id',
        'topUserId' => 'nullable|exists:users,id',
    ];

    protected $messages = [
        'name.required' => 'Name is required.',
        'email.required' => 'Email is required.',
        'email.email' => 'Please enter a valid email address.',
        'email.unique' => 'This email is already registered.',
        'username.unique' => 'This username is already taken.',
        'password.required' => 'Password is required.',
        'password.min' => 'Password must be at least 8 characters.',
        'password.confirmed' => 'Password confirmation does not match.',
        'userType.required' => 'User type is required.',
        'userType.in' => 'Please select a valid user type.',
        'agencyId.exists' => 'Selected agency does not exist.',
        'taxiProviderId.exists' => 'Selected taxi provider does not exist.',
        'topUserId.exists' => 'Selected top user does not exist.',
    ];

    public function saveUser()
    {
        $this->validate();

        $this->isLoading = true;
        $this->errorMessage = '';
        $this->successMessage = '';

        try {
            $userService = app(UserService::class);

            $userData = [
                'name' => $this->name,
                'email' => $this->email,
                'username' => $this->username,
                'password' => $this->password,
                'user_type' => $this->userType,
                'is_active' => $this->isActive,
                'is_admin' => $this->isAdmin,
                'agency_id' => $this->agencyId,
                'taxi_provider_id' => $this->taxiProviderId,
                'top_user_id' => $this->topUserId,
            ];

            $result = $userService->createUser($userData);

            if ($result['success']) {
                $this->successMessage = $result['message'];
                $this->resetForm();
                $this->dispatch('refreshUsers');
            } else {
                $this->errorMessage = $result['message'];
            }

        } catch (\Exception $e) {
            $this->errorMessage = 'An error occurred while creating the user: ' . $e->getMessage();
        }

        $this->isLoading = false;
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->username = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->userType = 'customer';
        $this->isActive = true;
        $this->isAdmin = false;
        $this->agencyId = null;
        $this->taxiProviderId = null;
        $this->topUserId = null;
    }

    public function render()
    {
        return view('livewire.admin.users.user-create');
    }
}
