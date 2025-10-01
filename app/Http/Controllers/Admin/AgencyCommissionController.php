<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agencies\Agencies;
use App\Repositories\CommissionRepository;

class AgencyCommissionController extends Controller
{
    public function __construct(private CommissionRepository $repository)
    {
    }

    public function index(Agencies $agency)
    {
        $commissions = $this->repository->listForReferrer($agency, perPage: 25);
        return view('admin.agencies.commissions', [
            'agency' => $agency,
            'commissions' => $commissions,
        ]);
    }
}


