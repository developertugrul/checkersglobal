<?php

namespace App\Http\Controllers\Agency\Referrals;

use App\Http\Controllers\Controller;
use App\Models\Agencies\Agencies;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgencyReferralController extends Controller
{
    public function index(Request $request): View
    {
        $agency = $request->user()?->agency ?? $request->user()?->agencies()->first();
        $refCode = $agency?->unique_referrer_code;

        $referredAgencies = Agencies::query()
            ->when($agency, fn($q) => $q->where('referrer_id', $agency->id))
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('agency.referrals.index', [
            'agency' => $agency,
            'refCode' => $refCode,
            'referredAgencies' => $referredAgencies,
            'title' => __('agencies.referrals.title'),
        ]);
    }
}


