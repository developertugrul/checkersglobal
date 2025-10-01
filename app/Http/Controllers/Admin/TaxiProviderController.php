<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Agencies\AgencyService;
use App\Services\Taxi\TaxiProviderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class TaxiProviderController extends Controller
{
    public function __construct(
        protected readonly TaxiProviderService $taxiProviderService,
        protected readonly AgencyService $agencyService,
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'is_active' => $request->filled('is_active') ? (bool)$request->input('is_active') : null,
            'is_approved' => $request->filled('is_approved') ? (bool)$request->input('is_approved') : null,
            'owner_id' => $request->input('owner_id') ?: null,
            'referrer_id' => $request->input('referrer_id') ?: null,
        ];
        $filters = array_filter($filters, static fn($v) => !is_null($v));
        $search = (string)$request->input('q', '');
        $sortField = $request->input('sort_field', 'created_at');
        $sortDirection = $request->input('sort_direction', 'desc');
        $perPage = (int)$request->input('per_page', 20);

        $providers = $this->taxiProviderService->getTaxiProviders(
            $filters,
            $search,
            $sortField,
            $sortDirection,
            $perPage
        );

        $stats = $this->taxiProviderService->getTaxiProviderStats();

        return view('admin.taxi-providers.index', compact('providers','stats'));
    }

    public function create(): View
    {
        return view('admin.taxi-providers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required','string','max:255'],
            'owner_id' => ['nullable','integer','exists:users,id'],
            'unique_referrer_code' => ['nullable','string','max:20'],
            'is_active' => ['sometimes','boolean'],
            'is_approved' => ['sometimes','boolean'],
        ];
        $data = $request->validate($rules);
        if (empty($data['unique_referrer_code'])) {
            $data['unique_referrer_code'] = strtoupper(Str::random(8));
        }
        $data['is_active'] = $request->boolean('is_active');
        $data['is_approved'] = $request->boolean('is_approved');

        $this->taxiProviderService->createTaxiProvider($data);
        return redirect()->route('admin.taxi-providers.index')->with('status', __('Saved'));
    }

    public function show(int $provider): View
    {
        $prov = $this->taxiProviderService->getTaxiProviderWithRelations($provider);
        abort_if(!$prov, 404);
        return view('admin.taxi-providers.show', compact('prov'));
    }

    public function edit(int $provider): View
    {
        $prov = $this->taxiProviderService->getTaxiProviderById($provider);
        abort_if(!$prov, 404);
        return view('admin.taxi-providers.edit', compact('prov'));
    }

    public function update(Request $request, int $provider): RedirectResponse
    {
        $rules = [
            'name' => ['required','string','max:255'],
            'owner_id' => ['nullable','integer','exists:users,id'],
            'unique_referrer_code' => ['nullable','string','max:20'],
            'is_active' => ['sometimes','boolean'],
            'is_approved' => ['sometimes','boolean'],
        ];
        $data = $request->validate($rules);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_approved'] = $request->boolean('is_approved');
        $this->taxiProviderService->updateTaxiProvider($provider, $data);
        return redirect()->route('admin.taxi-providers.edit', $provider)->with('status', __('Updated'));
    }

    public function destroy(int $provider): RedirectResponse
    {
        $this->taxiProviderService->deleteTaxiProvider($provider);
        return redirect()->route('admin.taxi-providers.index')->with('status', __('Deleted'));
    }

    public function toggleStatus(int $provider): RedirectResponse
    {
        $this->taxiProviderService->toggleTaxiProviderStatus($provider);
        return back()->with('status', __('Updated'));
    }

    public function approve(int $provider): RedirectResponse
    {
        $this->taxiProviderService->approveTaxiProvider($provider);
        return back()->with('status', __('Updated'));
    }

    public function details(int $provider): View
    {
        $prov = $this->taxiProviderService->getTaxiProviderWithRelations($provider);
        abort_if(!$prov, 404);
        return view('admin.taxi-providers.partials.details', compact('prov'));
    }
}
