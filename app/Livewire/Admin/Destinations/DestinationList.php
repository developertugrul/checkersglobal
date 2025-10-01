<?php

namespace App\Livewire\Admin\Destinations;

use App\Services\Destinations\DestinationService;
use Livewire\Component;
use Livewire\WithPagination;

class DestinationList extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    protected $listeners = ['refreshDestinations' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function deleteDestination($id)
    {
        $destinationService = app(DestinationService::class);
        $result = $destinationService->deleteDestination($id);

        if ($result['success']) {
            session()->flash('success', $result['message']);
        } else {
            session()->flash('error', $result['message']);
        }

        $this->dispatch('refreshDestinations');
    }

    public function render()
    {
        $destinationService = app(DestinationService::class);
        $destinations = $destinationService->getFormattedDestinations();

        // Apply search filter
        if ($this->search) {
            $destinations = $destinations->filter(function ($destination) {
                $name = is_array($destination->name) ? $destination->name[app()->getLocale()] ?? $destination->name['en'] : $destination->name;
                return str_contains(strtolower($name), strtolower($this->search));
            });
        }

        // Apply sorting
        $destinations = $destinations->sortBy(function ($destination) {
            switch ($this->sortField) {
                case 'name':
                    $name = is_array($destination->name) ? $destination->name[app()->getLocale()] ?? $destination->name['en'] : $destination->name;
                    return strtolower($name);
                case 'created_at':
                    return $destination->created_at ?? now();
                default:
                    return $destination->{$this->sortField} ?? '';
            }
        });

        if ($this->sortDirection === 'desc') {
            $destinations = $destinations->reverse();
        }

        // Apply pagination
        $destinations = $destinations->forPage($this->getPage(), $this->perPage);

        return view('livewire.admin.destinations.destination-list', [
            'destinations' => $destinations,
            'totalDestinations' => $destinations->count()
        ]);
    }
}
