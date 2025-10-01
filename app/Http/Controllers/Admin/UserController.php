<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Users\UserStoreRequest;
use App\Http\Requests\Admin\Users\UserUpdateRequest;
use App\Models\User;
use App\Services\Agencies\AgencyService;
use App\Services\Taxi\TaxiProviderService;
use App\Services\Users\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected readonly UserService $userService,
        protected readonly AgencyService $agencyService,
        protected readonly TaxiProviderService $taxiProviderService,
    ) {}

    public function index(Request $request): View
    {
        $allowedSortFields = ['created_at', 'name', 'email', 'user_type', 'is_active'];
        $allowedDirections = ['asc', 'desc'];
        $perPageOptions = [10, 15, 25, 50, 100];

        $rawFilters = $request->only([
            'search',
            'user_type',
            'is_active',
            'is_admin',
            'agency_id',
            'taxi_provider_id',
            'sort',
            'direction',
        ]);

        $requestedSort = $rawFilters['sort'] ?? null;
        $sortField = in_array($requestedSort, $allowedSortFields, true)
            ? $requestedSort
            : 'created_at';

        $requestedDirection = $rawFilters['direction'] ?? null;
        $normalizedDirection = $requestedDirection !== null
            ? Str::lower((string) $requestedDirection)
            : null;
        $sortDirection = in_array($normalizedDirection, $allowedDirections, true)
            ? $normalizedDirection
            : 'desc';

        $filters = [
            'search' => $rawFilters['search'] ?? '',
            'user_type' => $rawFilters['user_type'] ?? '',
            'is_active' => $request->has('is_active') && $rawFilters['is_active'] !== ''
                ? filter_var($rawFilters['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                : null,
            'is_admin' => $request->has('is_admin') && $rawFilters['is_admin'] !== ''
                ? filter_var($rawFilters['is_admin'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                : null,
            'agency_id' => $rawFilters['agency_id'] ?? null,
            'taxi_provider_id' => $rawFilters['taxi_provider_id'] ?? null,
            'sort_field' => $sortField,
            'sort_direction' => $sortDirection,
        ];

        $perPage = (int) $request->input('per_page', 15);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 15;
        }

        /** @var LengthAwarePaginator $users */
        $users = $this->userService->getUsers($filters, $perPage);
        $users->appends($request->query());

        $stats = $this->userService->getUserStats();
        $agencies = $this->agencyService->getActiveAgencies();
        $taxiProviders = $this->taxiProviderService->getActiveTaxiProviders();

        return view('admin.users.index', [
            'users' => $users,
            'stats' => $stats,
            'filters' => Arr::except($filters, ['sort_field', 'sort_direction']),
            'sort' => [
                'field' => $sortField,
                'direction' => $sortDirection,
            ],
            'perPage' => $perPage,
            'perPageOptions' => $perPageOptions,
            'agencies' => $agencies,
            'taxiProviders' => $taxiProviders,
            'userTypes' => $this->userTypeOptions(),
            'query' => $request->query(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'agencies' => $this->agencyService->getActiveAgencies(),
            'taxiProviders' => $this->taxiProviderService->getActiveTaxiProviders(),
            'userTypes' => $this->userTypeOptions(),
        ]);
    }

    public function store(UserStoreRequest $request): RedirectResponse
    {
        $payload = $request->validated();
        $payload['is_active'] = $payload['is_active'] ?? true;
        $payload['is_admin'] = $payload['is_admin'] ?? ($payload['user_type'] === 'admin' || $payload['user_type'] === 'super_admin');

        $result = $this->userService->createUser($payload);

        if (! ($result['success'] ?? false)) {
            return back()->withInput()->with('error', $result['message'] ?? __('users.messages.create_error'));
        }

        return redirect()
            ->route('admin.users.edit', $result['user']->id)
            ->with('success', $result['message'] ?? __('users.messages.create_success'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user->load(['agency', 'taxiProvider']),
            'agencies' => $this->agencyService->getActiveAgencies(),
            'taxiProviders' => $this->taxiProviderService->getActiveTaxiProviders(),
            'userTypes' => $this->userTypeOptions(),
        ]);
    }

    public function update(UserUpdateRequest $request, User $user): RedirectResponse
    {
        $payload = $request->validated();
        $payload['is_active'] = $payload['is_active'] ?? false;
        $payload['is_admin'] = $payload['is_admin'] ?? false;

        $result = $this->userService->updateUser($user->id, $payload);

        if (! ($result['success'] ?? false)) {
            return back()->withInput()->with('error', $result['message'] ?? __('users.messages.update_error'));
        }

        return redirect()
            ->route('admin.users.edit', $user->id)
            ->with('success', $result['message'] ?? __('users.messages.update_success'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $result = $this->userService->deleteUser($user->id);

        $redirect = redirect()->route('admin.users.index', $request->except(['_token', '_method']));

        if (! ($result['success'] ?? false)) {
            return $redirect->with('error', $result['message'] ?? __('users.messages.delete_error'));
        }

        return $redirect->with('success', $result['message'] ?? __('users.messages.delete_success'));
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        $result = $this->userService->toggleUserStatus($user->id);

        $redirect = redirect()->route('admin.users.index', $request->except(['_token', '_method']));

        if (! ($result['success'] ?? false)) {
            return $redirect->with('error', $result['message'] ?? __('users.messages.status_error'));
        }

        return $redirect->with('success', $result['message'] ?? __('users.messages.status_success'));
    }

    private function userTypeOptions(): array
    {
        return [
            'super_admin' => __('users.user_types.super_admin'),
            'admin' => __('users.user_types.admin'),
            'agency' => __('users.user_types.agency'),
            'provider' => __('users.user_types.provider'),
            'customer' => __('users.user_types.customer'),
            'employee' => __('users.user_types.employee'),
        ];
    }
}
