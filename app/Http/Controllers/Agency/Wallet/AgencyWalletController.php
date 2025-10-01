<?php

namespace App\Http\Controllers\Agency\Wallet;

use App\Http\Controllers\Controller;
use App\Models\Agencies\AgencyWalletTransaction;
use App\Services\Agencies\AgencyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgencyWalletController extends Controller
{
    public function __construct(private readonly AgencyService $agencyService)
    {
    }

    public function index(Request $request): View
    {
        $agency = $request->user()?->agency ?? $request->user()?->agencies()->first();
        $walletSummary = $agency ? $this->agencyService->getAgencyFinancialSummary($agency->id) : null;
        $transactions = AgencyWalletTransaction::query()
            ->when($agency, fn($q) => $q->where('agency_id', $agency->id))
            ->latest('transacted_at')
            ->paginate(10);

        return view('agency.wallet.index', [
            'agency' => $agency,
            'walletSummary' => $walletSummary,
            'transactions' => $transactions,
            'title' => __('agencies.wallet.title'),
        ]);
    }
}


