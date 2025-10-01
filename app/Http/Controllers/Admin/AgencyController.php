<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Agencies\AgencyStoreRequest;
use App\Http\Requests\Admin\Agencies\AgencyUpdateRequest;
use App\Models\Agencies\Agencies;
use App\Models\Agencies\AgencyWalletTransaction;
use App\Models\User;
use App\Services\Agencies\AgencyService;
use App\Services\Users\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AgencyController extends Controller
{
    public function __construct(
        protected readonly AgencyService $agencyService,
        protected readonly UserService $userService,
    ) {}

    public function index(Request $request): View
    {
        $allowedSortFields = ['created_at', 'name', 'commission_rate', 'current_debt', 'payment_period'];
        $allowedDirections = ['asc', 'desc'];
        $perPageOptions = [10, 15, 25, 50, 100];

        $sortField = in_array($request->string('sort')->toString() ?: 'created_at', $allowedSortFields, true)
            ? ($request->string('sort')->toString() ?: 'created_at')
            : 'created_at';
        $sortDirection = in_array(Str::lower($request->string('direction')->toString() ?: 'desc'), $allowedDirections, true)
            ? Str::lower($request->string('direction')->toString() ?: 'desc')
            : 'desc';

        $filters = [];
        if ($request->has('is_active') && $request->filled('is_active')) {
            $filters['is_active'] = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        }
        if ($request->has('is_approved') && $request->filled('is_approved')) {
            $filters['is_approved'] = filter_var($request->input('is_approved'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        }
        if ($request->has('can_borrow') && $request->filled('can_borrow')) {
            $filters['can_borrow'] = filter_var($request->input('can_borrow'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        }
        if ($request->filled('owner_id')) {
            $filters['owner_id'] = $request->input('owner_id');
        }
        if ($request->filled('referrer_id')) {
            $filters['referrer_id'] = $request->input('referrer_id');
        }

        $perPage = (int) $request->input('per_page', 15);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 15;
        }

        /** @var LengthAwarePaginator $agencies */
        $agencies = $this->agencyService->getAgencies(
            Arr::only($filters, ['is_active', 'is_approved', 'can_borrow', 'owner_id', 'referrer_id']),
            $request->string('search')->toString() ?? '',
            $sortField,
            $sortDirection,
            $perPage
        );
        $agencies->appends($request->query());

        $stats = $this->agencyService->getAgencyStats();
        $owners = User::query()->orderBy('name')->limit(200)->get(['id', 'name']);
        $referrers = $this->agencyService->getActiveAgencies();

        return view('admin.agencies.index', [
            'agencies' => $agencies,
            'stats' => $stats,
            'filters' => $filters,
            'sort' => [
                'field' => $sortField,
                'direction' => $sortDirection,
            ],
            'perPage' => $perPage,
            'perPageOptions' => $perPageOptions,
            'owners' => $owners,
            'referrers' => $referrers,
            'query' => $request->query(),
        ]);
    }

    public function create(): View
    {
        return view('admin.agencies.create', [
            'owners' => User::query()->orderBy('name')->limit(200)->get(['id', 'name']),
            'referrers' => $this->agencyService->getActiveAgencies(),
        ]);
    }

    public function store(AgencyStoreRequest $request): RedirectResponse
    {
        $payload = $request->validated();

        try {
            $agency = $this->agencyService->createAgency($payload);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.agencies.show', $agency->id)
            ->with('success', __('agencies.messages.create_success'));
    }

    public function show(Agencies $agency): View
    {
        $agency->load(['owner', 'referrer', 'generalInfo', 'customers', 'reservations']);

        $walletTransactions = AgencyWalletTransaction::query()
            ->where('agency_id', $agency->id)
            ->latest('transacted_at')
            ->paginate(10);

        $walletSummary = [
            'commission_rate' => $agency->commission_rate,
            'debt_limit' => $agency->debt_limit,
            'current_debt' => $agency->current_debt,
            'available_credit' => $agency->debt_limit - $agency->current_debt,
            'can_borrow' => $agency->can_borrow,
            'payment_period' => $agency->payment_period,
        ];

        return view('admin.agencies.show', [
            'agency' => $agency,
            'walletSummary' => $walletSummary,
            'walletTransactions' => $walletTransactions,
        ]);
    }

    public function edit(Agencies $agency): View
    {
        $agency->load(['owner', 'referrer']);

        return view('admin.agencies.edit', [
            'agency' => $agency,
            'owners' => User::query()->orderBy('name')->limit(200)->get(['id', 'name']),
            'referrers' => $this->agencyService->getActiveAgencies()->where('id', '!=', $agency->id),
        ]);
    }

    public function update(AgencyUpdateRequest $request, Agencies $agency): RedirectResponse
    {
        $payload = $request->validated();

        try {
            $this->agencyService->updateAgency($agency->id, $payload);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.agencies.edit', $agency->id)
            ->with('success', __('agencies.messages.update_success'));
    }

    public function destroy(Request $request, Agencies $agency): RedirectResponse
    {
        try {
            $this->agencyService->deleteAgency($agency->id);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.agencies.index', Arr::except($request->all(), ['_token', '_method']))
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.agencies.index', Arr::except($request->all(), ['_token', '_method']))
            ->with('success', __('agencies.messages.delete_success'));
    }

    public function toggleStatus(Request $request, Agencies $agency): RedirectResponse
    {
        try {
            $this->agencyService->toggleAgencyStatus($agency->id);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.agencies.index', Arr::except($request->all(), ['_token', '_method']))
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.agencies.index', Arr::except($request->all(), ['_token', '_method']))
            ->with('success', __('agencies.messages.status_success'));
    }

    public function approve(Request $request, Agencies $agency): RedirectResponse
    {
        try {
            $this->agencyService->approveAgency($agency->id);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.agencies.index', Arr::except($request->all(), ['_token', '_method']))
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.agencies.index', Arr::except($request->all(), ['_token', '_method']))
            ->with('success', __('agencies.messages.approve_success'));
    }
}
