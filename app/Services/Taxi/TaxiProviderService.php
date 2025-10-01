<?php

namespace App\Services\Taxi;

use App\Models\Taxi\TaxiProvider;
use App\Repositories\Taxi\TaxiProviderRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TaxiProviderService
{
    protected $taxiProviderRepository;

    public function __construct(TaxiProviderRepository $taxiProviderRepository)
    {
        $this->taxiProviderRepository = $taxiProviderRepository;
    }

    public function getTaxiProviders($filters = [], $search = '', $sortField = 'created_at', $sortDirection = 'desc', $perPage = 15)
    {
        return $this->taxiProviderRepository->getTaxiProviders($filters, $search, $sortField, $sortDirection, $perPage);
    }

    public function getTaxiProviderById($id)
    {
        return $this->taxiProviderRepository->findById($id);
    }

    public function createTaxiProvider($data)
    {
        // Generate unique referrer code if not provided
        if (empty($data['unique_referrer_code'])) {
            $data['unique_referrer_code'] = $this->generateUniqueReferrerCode();
        }

        // Set default values
        $data['is_active'] = $data['is_active'] ?? true;
        $data['is_approved'] = $data['is_approved'] ?? false;

        return $this->taxiProviderRepository->create($data);
    }

    public function updateTaxiProvider($id, $data)
    {
        $taxiProvider = $this->taxiProviderRepository->findById($id);

        if (!$taxiProvider) {
            throw new \Exception('Taxi provider not found');
        }

        return $this->taxiProviderRepository->update($id, $data);
    }

    public function deleteTaxiProvider($id)
    {
        $taxiProvider = $this->taxiProviderRepository->findById($id);

        if (!$taxiProvider) {
            throw new \Exception('Taxi provider not found');
        }

        // Check if taxi provider has active reservations
        if ($taxiProvider->reservations()->where('status', '!=', 'cancelled')->count() > 0) {
            throw new \Exception('Cannot delete taxi provider with active reservations');
        }

        return $this->taxiProviderRepository->delete($id);
    }

    public function toggleTaxiProviderStatus($id)
    {
        $taxiProvider = $this->taxiProviderRepository->findById($id);

        if (!$taxiProvider) {
            throw new \Exception('Taxi provider not found');
        }

        $taxiProvider->is_active = !$taxiProvider->is_active;
        $taxiProvider->save();

        return $taxiProvider;
    }

    public function approveTaxiProvider($id)
    {
        $taxiProvider = $this->taxiProviderRepository->findById($id);

        if (!$taxiProvider) {
            throw new \Exception('Taxi provider not found');
        }

        $taxiProvider->is_approved = true;
        $taxiProvider->save();

        return $taxiProvider;
    }

    public function getTaxiProviderStats()
    {
        return [
            'total' => $this->taxiProviderRepository->count(),
            'active' => $this->taxiProviderRepository->count(['is_active' => true]),
            'approved' => $this->taxiProviderRepository->count(['is_approved' => true]),
            'pending' => $this->taxiProviderRepository->count(['is_approved' => false]),
        ];
    }

    public function searchTaxiProviders($query)
    {
        return $this->taxiProviderRepository->searchTaxiProviders($query);
    }

    public function getTaxiProvidersByOwner($ownerId)
    {
        return $this->taxiProviderRepository->getTaxiProvidersByOwner($ownerId);
    }

    public function getActiveTaxiProviders()
    {
        return $this->taxiProviderRepository->getActiveTaxiProviders();
    }

    public function getRecentTaxiProviders($limit = 10)
    {
        return $this->taxiProviderRepository->getRecentTaxiProviders($limit);
    }

    public function getTaxiProviderWithRelations($id)
    {
        return $this->taxiProviderRepository->getTaxiProviderWithRelations($id);
    }

    private function generateUniqueReferrerCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while ($this->taxiProviderRepository->referrerCodeExists($code));

        return $code;
    }

    public function getTaxiProvidersByReferrer($referrerId)
    {
        return $this->taxiProviderRepository->getTaxiProvidersByReferrer($referrerId);
    }

    public function getTaxiProvidersNeedingApproval()
    {
        return $this->taxiProviderRepository->getTaxiProvidersNeedingApproval();
    }
}
