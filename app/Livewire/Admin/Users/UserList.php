<?php

namespace App\Livewire\Admin\Users;

use App\Services\Users\UserService;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;

    public $search = '';
    public $userType = '';
    public $isActive = '';
    public $isAdmin = '';
    public $perPage = 15;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'userType' => ['except' => ''],
        'isActive' => ['except' => ''],
        'isAdmin' => ['except' => ''],
        'perPage' => ['except' => 15],
    ];

    protected $listeners = ['refreshUsers' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingUserType()
    {
        $this->resetPage();
    }

    public function updatingIsActive()
    {
        $this->resetPage();
    }

    public function updatingIsAdmin()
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

    public function deleteUser($id)
    {
        $userService = app(UserService::class);
        $result = $userService->deleteUser($id);

        if ($result['success']) {
            session()->flash('success', $result['message']);
        } else {
            session()->flash('error', $result['message']);
        }

        $this->dispatch('refreshUsers');
    }

    public function toggleUserStatus($id)
    {
        $userService = app(UserService::class);
        $result = $userService->toggleUserStatus($id);

        if ($result['success']) {
            session()->flash('success', $result['message']);
        } else {
            session()->flash('error', $result['message']);
        }

        $this->dispatch('refreshUsers');
    }

    public function render()
    {
        $userService = app(UserService::class);

        $filters = [
            'search' => $this->search,
            'user_type' => $this->userType,
            'is_active' => $this->isActive !== '' ? (bool) $this->isActive : null,
            'is_admin' => $this->isAdmin !== '' ? (bool) $this->isAdmin : null,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        $users = $userService->getUsers($filters, $this->perPage);
        $stats = $userService->getUserStats();

        return view('livewire.admin.users.user-list', [
            'users' => $users,
            'stats' => $stats
        ]);
    }
}
