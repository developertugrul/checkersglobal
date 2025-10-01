<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Services\Settings\PromoCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class PromoCodeController extends Controller
{
    public function __construct(private readonly PromoCodeService $promoCodeService)
    {
    }

    public function index(Request $request): View
    {
        $perPage = (int)($request->input('per_page', 20));
        $filters = [
            'is_active' => $request->filled('is_active') ? (bool)$request->input('is_active') : null,
            'validity_period' => $request->input('validity_period') ?: null,
            'discount_type' => $request->input('discount_type') ?: null,
            'sort_field' => $request->input('sort_field') ?: 'created_at',
            'sort_direction' => $request->input('sort_direction') ?: 'desc',
        ];
        $filters = array_filter($filters, static fn($v) => !is_null($v));
        $promos = $this->promoCodeService->getPromoCodes($filters, $perPage);
        $stats = $this->promoCodeService->getPromoCodeStats();
        return view('admin.settings.promo-codes.index', compact('promos','stats'));
    }

    public function details(int $promoCode): View
    {
        $promo = $this->promoCodeService->getPromoCodeWithRelations($promoCode);
        abort_if(!$promo, 404);
        return view('admin.settings.promo-codes.partials.details', compact('promo'));
    }

    public function create(): View
    {
        return view('admin.settings.promo-codes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'user_id' => ['nullable','integer','exists:users,id'],
            'code' => ['required','string','max:100'],
            'description' => ['nullable','string','max:500'],
            'discount_amount' => ['nullable','numeric','min:0'],
            'discount_percentage' => ['nullable','numeric','min:0','max:100'],
            'valid_from' => ['nullable','date'],
            'valid_until' => ['nullable','date','after_or_equal:valid_from'],
            'usage_limit' => ['nullable','integer','min:0'],
            'is_active' => ['sometimes','boolean'],
            'is_single_use' => ['sometimes','boolean'],
        ];
        $data = $request->validate($rules);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_single_use'] = $request->boolean('is_single_use');
        $data['total_used'] = 0;
        $this->promoCodeService->createPromoCode($data);
        return redirect()->route('admin.settings.promo-codes.index')->with('status', __('Saved'));
    }

    public function edit(int $promoCode): View
    {
        $promo = $this->promoCodeService->getPromoCodeById($promoCode);
        abort_if(!$promo, 404);
        return view('admin.settings.promo-codes.edit', compact('promo'));
    }

    public function update(Request $request, int $promoCode): RedirectResponse
    {
        $rules = [
            'user_id' => ['nullable','integer','exists:users,id'],
            'code' => ['required','string','max:100'],
            'description' => ['nullable','string','max:500'],
            'discount_amount' => ['nullable','numeric','min:0'],
            'discount_percentage' => ['nullable','numeric','min:0','max:100'],
            'valid_from' => ['nullable','date'],
            'valid_until' => ['nullable','date','after_or_equal:valid_from'],
            'usage_limit' => ['nullable','integer','min:0'],
            'is_active' => ['sometimes','boolean'],
            'is_single_use' => ['sometimes','boolean'],
        ];
        $data = $request->validate($rules);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_single_use'] = $request->boolean('is_single_use');
        $this->promoCodeService->updatePromoCode($promoCode, $data);
        return redirect()->route('admin.settings.promo-codes.edit', $promoCode)->with('status', __('Updated'));
    }

    public function destroy(int $promoCode): RedirectResponse
    {
        $this->promoCodeService->deletePromoCode($promoCode);
        return redirect()->route('admin.settings.promo-codes.index')->with('status', __('Deleted'));
    }

    public function toggle(int $promoCode): RedirectResponse
    {
        $this->promoCodeService->togglePromoCodeStatus($promoCode);
        return back()->with('status', __('Updated'));
    }
}
