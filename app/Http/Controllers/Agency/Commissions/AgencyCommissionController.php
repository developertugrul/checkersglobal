<?php

namespace App\Http\Controllers\Agency\Commissions;

use App\Http\Controllers\Controller;
use App\Models\Agencies\Agencies;
use App\Repositories\CommissionRepository;
use Illuminate\Support\Facades\Auth;

class AgencyCommissionController extends Controller
{
    public function __construct(private CommissionRepository $repository)
    {
    }

    public function index()
    {
        $user = Auth::user();
        /** @var Agencies|null $agency */
        $agency = $user?->agency;
        abort_unless($agency, 404);

        // Referrer commissions earned by this agency
        $commissions = $this->repository->listForReferrer($agency, perPage: 20);

        return view('agency.commissions.index', [
            'agency' => $agency,
            'commissions' => $commissions,
        ]);
    }
}


