<?php

namespace App\Livewire\Admin\Destinations;

use App\Services\Destinations\DestinationService;
use Livewire\Component;
use Livewire\WithFileUploads;

class DestinationCreate extends Component
{
    use WithFileUploads;

    public $name = '';
    public $description = '';
    public $searchQuery = '';
    public $geojsonString = '';
    public $selectedPlace = null;
    public $isLoading = false;
    public $errorMessage = '';
    public $successMessage = '';
    public $showMap = false;
    public $mapData = null;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'searchQuery' => 'required_without:geojsonString|string|min:3',
        'geojsonString' => 'required_without:searchQuery|json',
    ];

    protected $messages = [
        'name.required' => 'Destinasyon adı gereklidir.',
        'searchQuery.required_without' => 'Arama sorgusu veya GeoJSON verisi gereklidir.',
        'geojsonString.required_without' => 'GeoJSON verisi veya arama sorgusu gereklidir.',
        'geojsonString.json' => 'Geçersiz JSON formatı.',
    ];

    public function searchNominatim()
    {
        $this->validate([
            'searchQuery' => 'required|string|min:3'
        ]);

        $this->isLoading = true;
        $this->errorMessage = '';
        $this->selectedPlace = null;

        try {
            $destinationService = app(DestinationService::class);
            $result = $destinationService->fetchBoundaryFromNominatim($this->searchQuery);

            if ($result['success']) {
                $this->selectedPlace = $result['data'];
                $this->name = $this->selectedPlace['display_name'];
                $this->showMap = true;
                $this->mapData = $result['data']['geometry'];
                $this->successMessage = 'Konum bulundu! Haritada önizleyebilirsiniz.';
            } else {
                $this->errorMessage = $result['message'];
            }
        } catch (\Exception $e) {
            $this->errorMessage = 'Arama sırasında bir hata oluştu: ' . $e->getMessage();
        }

        $this->isLoading = false;
    }

    public function validateGeoJson()
    {
        $this->validate([
            'geojsonString' => 'required|json'
        ]);

        try {
            $geojsonData = json_decode($this->geojsonString, true, 512, JSON_THROW_ON_ERROR);

            if (!isset($geojsonData['type']) || $geojsonData['type'] !== 'FeatureCollection' ||
                empty($geojsonData['features']) || !isset($geojsonData['features'][0]['geometry'])) {
                $this->errorMessage = 'Geçersiz GeoJSON formatı. FeatureCollection tipinde olmalı ve geometry içermelidir.';
                return;
            }

            $this->mapData = $geojsonData['features'][0]['geometry'];
            $this->showMap = true;
            $this->errorMessage = '';
            $this->successMessage = 'GeoJSON doğrulandı! Haritada önizleyebilirsiniz.';

        } catch (\Exception $e) {
            $this->errorMessage = 'GeoJSON doğrulanamadı: ' . $e->getMessage();
        }
    }

    public function saveDestination()
    {
        $this->validate();

        $this->isLoading = true;
        $this->errorMessage = '';

        try {
            $destinationService = app(DestinationService::class);

            if ($this->selectedPlace) {
                // Save from Nominatim data
                $result = $destinationService->storeFromNominatim($this->selectedPlace, $this->name);
            } else {
                // Save from manual GeoJSON
                $result = $destinationService->storeFromManualGeoJson($this->geojsonString, $this->name);
            }

            if ($result['success']) {
                $this->successMessage = $result['message'];
                $this->resetForm();
                $this->dispatch('refreshDestinations');
            } else {
                $this->errorMessage = $result['message'];
            }

        } catch (\Exception $e) {
            $this->errorMessage = 'Destinasyon kaydedilirken bir hata oluştu: ' . $e->getMessage();
        }

        $this->isLoading = false;
    }

    public function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->searchQuery = '';
        $this->geojsonString = '';
        $this->selectedPlace = null;
        $this->showMap = false;
        $this->mapData = null;
        $this->errorMessage = '';
        $this->successMessage = '';
    }

    public function render()
    {
        return view('livewire.admin.destinations.destination-create');
    }
}
