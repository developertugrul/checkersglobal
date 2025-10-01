<?php

namespace App\Http\Controllers\TaxiProvider\Settings;

use App\Http\Controllers\Controller;
use App\Models\Taxi\TaxiProvider;
use App\Services\Taxi\TaxiProviderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaxiProviderSettingsController extends Controller
{
    public function __construct(private readonly TaxiProviderService $service)
    {
    }

    public function company(Request $request): View
    {
        $provider = $request->user()?->taxiProvider;
        return view('taxi_provider.settings.company', [
            'provider' => $provider,
            'title' => __('agencies.settings.company'),
        ]);
    }

    public function updateCompany(Request $request): RedirectResponse
    {
        $user = $request->user();
        $provider = $user?->taxiProvider;

        $validated = $request->validate([
            'name' => ['required','string','max:255'],
        ]);

        if ($provider) {
            $this->service->updateTaxiProvider($provider->id, $validated);
        } else {
            $payload = array_merge($validated, [
                'owner_id' => $user->id,
                'is_active' => true,
                'is_approved' => false,
            ]);
            $prov = $this->service->createTaxiProvider($payload);
            $user->taxi_provider_id = $prov->id;
            $user->save();
        }

        return redirect()->route('taxi_provider.waiting')->with('success', __('agencies.messages.update_success'));
    }
}


