<?php

namespace App\Livewire\Admin\Destinations;

use App\Models\Destination\Destinations;
use App\Services\Destinations\DestinationService;
use Livewire\Component;

class DestinationEdit extends Component
{
    public $destinationId;
    public $destination;
    public $name = '';
    public $description = '';
    public $geojsonString = '';
    public $isLoading = false;
    public $errorMessage = '';
    public $successMessage = '';
    public $showMap = false;
    public $mapData = null;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'geojsonString' => 'nullable|json',
    ];

    protected $messages = [
        'name.required' => 'Destinasyon adı gereklidir.',
        'geojsonString.json' => 'Geçersiz JSON formatı.',
    ];

    public function mount($id)
    {
        $this->destinationId = $id;
        $this->loadDestination();
    }

    public function loadDestination()
    {
        $this->destination = Destinations::findOrFail($this->destinationId);

        // Get the name in current locale
        $name = $this->destination->name;
        if (is_array($name)) {
            $this->name = $name[app()->getLocale()] ?? $name['en'] ?? '';
        } else {
            $this->name = $name;
        }

        $this->description = $this->destination->description ?? '';

        // Load existing boundary data for map
        if ($this->destination->boundary) {
            $this->mapData = $this->destination->boundary;
            $this->showMap = true;
        }
    }

    public function validateGeoJson()
    {
        if (empty($this->geojsonString)) {
            $this->errorMessage = '';
            return;
        }

        $this->validate([
            'geojsonString' => 'json'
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

    public function updateDestination()
    {
        $this->validate();

        $this->isLoading = true;
        $this->errorMessage = '';

        try {
            $destinationService = app(DestinationService::class);

            $updateData = [
                'name' => $this->name,
                'description' => $this->description,
            ];

            // If new GeoJSON is provided, update boundary
            if (!empty($this->geojsonString)) {
                $geojsonData = json_decode($this->geojsonString, true, 512, JSON_THROW_ON_ERROR);
                $updateData['boundary'] = $geojsonData['features'][0]['geometry'];
            }

            $result = $destinationService->updateDestination($this->destinationId, $updateData);

            if ($result['success']) {
                $this->successMessage = $result['message'];
                $this->loadDestination(); // Reload to get updated data
                $this->dispatch('refreshDestinations');
            } else {
                $this->errorMessage = $result['message'];
            }

        } catch (\Exception $e) {
            $this->errorMessage = 'Destinasyon güncellenirken bir hata oluştu: ' . $e->getMessage();
        }

        $this->isLoading = false;
    }

    public function render()
    {
        return view('livewire.admin.destinations.destination-edit');
    }
}
