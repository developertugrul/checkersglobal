<?php

namespace App\Http\Controllers\Agency\Settings;

use App\Http\Controllers\Controller;
use App\Models\Agencies\Agencies;
use App\Services\Agencies\AgencyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgencySettingsController extends Controller
{
    public function __construct(private readonly AgencyService $agencyService)
    {
    }

    public function company(Request $request): View
    {
        $agency = $request->user()?->agency ?? $request->user()?->agencies()->first();

        return view('agency.settings.company', [
            'agency' => $agency,
            'title' => __('agencies.settings.company'),
        ]);
    }

    public function updateCompany(Request $request): RedirectResponse
    {
        $user = $request->user();
        $agency = $user?->agency ?? $user?->agencies()->first();

        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'commission_rate' => ['nullable','numeric','min:0','max:100'],
            'can_borrow' => ['sometimes','boolean'],
            'debt_limit' => ['nullable','numeric','min:0'],
            'payment_period' => ['nullable','integer','min:1','max:365'],
        ]);

        if ($agency) {
            $this->agencyService->updateAgency($agency->id, $validated);
        } else {
            // Create new agency bound to this user (owner)
            $payload = array_merge($validated, [
                'owner_id' => $user->id,
                'is_active' => true,
                'is_approved' => false,
            ]);
            // Attach referrer via session code if provided during registration
            $refCode = (string) $request->session()->pull('agency_referrer_code', '');
            if ($refCode !== '') {
                $refAgency = \App\Models\Agencies\Agencies::where('unique_referrer_code', $refCode)->first();
                if ($refAgency) {
                    $payload['referrer_id'] = $refAgency->id;
                }
            }
            $agency = $this->agencyService->createAgency($payload);
            // Link user → agency
            $user->agency_id = $agency->id;
            $user->save();

            // TODO: send admin notification email and set waiting flag
        }

        return redirect()->route('agency.waiting')->with('success', __('agencies.messages.update_success'));
    }
}


