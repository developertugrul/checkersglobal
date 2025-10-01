<?php

namespace App\Services\Agencies;

use App\Models\Agencies\Agencies;
use App\Repositories\Agencies\AgencyRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgencyService
{
    protected $agencyRepository;

    public function __construct(AgencyRepository $agencyRepository)
    {
        $this->agencyRepository = $agencyRepository;
    }

    public function getAgencies($filters = [], $search = '', $sortField = 'created_at', $sortDirection = 'desc', $perPage = 15)
    {
        return $this->agencyRepository->getAgencies($filters, $search, $sortField, $sortDirection, $perPage);
    }

    public function getAgencyById($id)
    {
        return $this->agencyRepository->findById($id);
    }

    public function createAgency($data)
    {
        // Generate unique referrer code if not provided
        if (empty($data['unique_referrer_code'])) {
            $data['unique_referrer_code'] = $this->generateUniqueReferrerCode();
        }

        // Set default values
        $data['is_active'] = $data['is_active'] ?? true;
        $data['is_approved'] = $data['is_approved'] ?? false;
        $data['can_borrow'] = $data['can_borrow'] ?? false;
        $data['commission_rate'] = $data['commission_rate'] ?? 0;
        $data['debt_limit'] = $data['debt_limit'] ?? 0;
        $data['current_debt'] = $data['current_debt'] ?? 0;
        $data['payment_period'] = $data['payment_period'] ?? 30;

        return $this->agencyRepository->create($data);
    }

    public function updateAgency($id, $data)
    {
        $agency = $this->agencyRepository->findById($id);

        if (!$agency) {
            throw new \Exception('Agency not found');
        }

        return $this->agencyRepository->update($id, $data);
    }

    public function deleteAgency($id)
    {
        $agency = $this->agencyRepository->findById($id);

        if (!$agency) {
            throw new \Exception('Agency not found');
        }

        // Check if agency has active reservations
        if ($agency->reservations()->where('status', '!=', 'cancelled')->count() > 0) {
            throw new \Exception('Cannot delete agency with active reservations');
        }

        return $this->agencyRepository->delete($id);
    }

    public function toggleAgencyStatus($id)
    {
        $agency = $this->agencyRepository->findById($id);

        if (!$agency) {
            throw new \Exception('Agency not found');
        }

        $agency->is_active = !$agency->is_active;
        $agency->save();

        return $agency;
    }

    public function approveAgency($id)
    {
        $agency = $this->agencyRepository->findById($id);

        if (!$agency) {
            throw new \Exception('Agency not found');
        }

        $agency->is_approved = true;
        $agency->save();

        return $agency;
    }

    public function getAgencyStats()
    {
        return [
            'total' => $this->agencyRepository->count(),
            'active' => $this->agencyRepository->count(['is_active' => true]),
            'approved' => $this->agencyRepository->count(['is_approved' => true]),
            'pending' => $this->agencyRepository->count(['is_approved' => false]),
        ];
    }

    public function searchAgencies($query)
    {
        return $this->agencyRepository->searchAgencies($query);
    }

    public function getAgenciesByOwner($ownerId)
    {
        return $this->agencyRepository->getAgenciesByOwner($ownerId);
    }

    public function getActiveAgencies()
    {
        return $this->agencyRepository->getActiveAgencies();
    }

    public function getRecentAgencies($limit = 10)
    {
        return $this->agencyRepository->getRecentAgencies($limit);
    }

    public function getAgencyWithRelations($id)
    {
        return $this->agencyRepository->getAgencyWithRelations($id);
    }

    private function generateUniqueReferrerCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while ($this->agencyRepository->referrerCodeExists($code));

        return $code;
    }

    public function updateAgencyDebt($id, $amount)
    {
        $agency = $this->agencyRepository->findById($id);

        if (!$agency) {
            throw new \Exception('Agency not found');
        }

        $agency->current_debt += $amount;

        if ($agency->current_debt < 0) {
            $agency->current_debt = 0;
        }

        $agency->save();

        return $agency;
    }

    public function getAgencyFinancialSummary($id)
    {
        $agency = $this->agencyRepository->findById($id);

        if (!$agency) {
            throw new \Exception('Agency not found');
        }

        return [
            'commission_rate' => $agency->commission_rate,
            'debt_limit' => $agency->debt_limit,
            'current_debt' => $agency->current_debt,
            'available_credit' => $agency->debt_limit - $agency->current_debt,
            'can_borrow' => $agency->can_borrow,
            'payment_period' => $agency->payment_period,
        ];
    }
}
