<?php

namespace App\Livewire\Admin\VehicleTypes;

use App\Models\Vehicles\VehicleType;
use Livewire\Component;

class VehicleTypeList extends Component
{
    public array $types = [];

    public function mount(): void
    {
        $this->types = VehicleType::with('category')
            ->orderBy('sort_order')
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'name' => $t->getTranslation('name', app()->getLocale()),
                'category' => optional($t->category)->getTranslation('name', app()->getLocale()),
                'passenger_capacity' => $t->passenger_capacity,
                'is_active' => (bool) $t->is_active,
            ])->toArray();
    }

    public function render()
    {
        return view('livewire.admin.vehicle-types.vehicle-type-list');
    }
}

