<?php

namespace App\Livewire\Admin\Users;

use App\Services\Users\UserService;
use Livewire\Component;

class UserEdit extends Component
{
    public $userId;
    public $user;

    public $name = '';
    public $email = '';
    public $username = '';
    public $password = '';
    public $password_confirmation = '';
    public $userType = '';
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
        'email' => 'required|email',
        'username' => 'nullable|string|max:255',
        'password' => 'nullable|string|min:8|confirmed',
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
        'username.unique' => 'This username is already taken.',
        'password.min' => 'Password must be at least 8 characters.',
        'password.confirmed' => 'Password confirmation does not match.',
        'userType.required' => 'User type is required.',
        'userType.in' => 'Please select a valid user type.',
        'agencyId.exists' => 'Selected agency does not exist.',
        'taxiProviderId.exists' => 'Selected taxi provider does not exist.',
        'topUserId.exists' => 'Selected top user does not exist.',
    ];

    public function mount($id)
    {
        $this->userId = $id;
        $this->loadUser();
    }

    public function loadUser()
    {
        $userService = app(UserService::class);
        $this->user = $userService->getUserById($this->userId);

        if (!$this->user) {
            $this->errorMessage = 'User not found!';
            return;
        }

        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->username = $this->user->username;
        $this->userType = $this->user->user_type;
        $this->isActive = $this->user->is_active;
        $this->isAdmin = $this->user->is_admin;
        $this->agencyId = $this->user->agency_id;
        $this->taxiProviderId = $this->user->taxi_provider_id;
        $this->topUserId = $this->user->top_user_id;
    }

    public function updatedEmail($value)
    {
        if ($value !== $this->user->email) {
            $this->rules['email'] = 'required|email|unique:users,email,' . $this->userId;
        }
    }

    public function updatedUsername($value)
    {
        if ($value !== $this->user->username) {
            $this->rules['username'] = 'nullable|string|max:255|unique:users,username,' . $this->userId;
        }
    }

    public function updateUser()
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
                'user_type' => $this->userType,
                'is_active' => $this->isActive,
                'is_admin' => $this->isAdmin,
                'agency_id' => $this->agencyId,
                'taxi_provider_id' => $this->taxiProviderId,
                'top_user_id' => $this->topUserId,
            ];

            // Only include password if it's provided
            if (!empty($this->password)) {
                $userData['password'] = $this->password;
            }

            $result = $userService->updateUser($this->userId, $userData);

            if ($result['success']) {
                $this->successMessage = $result['message'];
                $this->loadUser(); // Reload user data
                $this->password = '';
                $this->password_confirmation = '';
                $this->dispatch('refreshUsers');
            } else {
                $this->errorMessage = $result['message'];
            }

        } catch (\Exception $e) {
            $this->errorMessage = 'An error occurred while updating the user: ' . $e->getMessage();
        }

        $this->isLoading = false;
    }

    public function render()
    {
        return view('livewire.admin.users.user-edit');
    }
}
