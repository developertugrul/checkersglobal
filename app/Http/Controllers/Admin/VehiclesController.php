<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicles\Vehicles;
use App\Models\Vehicles\VehicleType;
use App\Models\Taxi\TaxiProvider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehiclesController extends Controller
{
    public function index()
    {
        $vehicles = Vehicles::with(['vehicleType','taxiProvider'])
            ->orderByDesc('id')
            ->paginate(20);
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $types = VehicleType::orderBy('sort_order')->get();
        $providers = TaxiProvider::orderBy('name')->get();
        $drivers = User::orderBy('name')->get();
        $locales = ['tr','en','ru'];
        return view('admin.vehicles.create', compact('types','providers','drivers','locales'));
    }

    public function store(Request $request)
    {
        $rules = [
            'vehicle_type_id' => ['required','integer','exists:vehicle_types,id'],
            'taxi_provider_id' => ['nullable','integer','exists:taxi_providers,id'],
            'driver_id' => ['nullable','integer','exists:users,id'],
            'license_plate' => ['required','string','max:50'],
            'brand' => ['required','string','max:100'],
            'model' => ['required','string','max:100'],
            'year' => ['required','integer','min:1900','max:'.date('Y')],
            'seating_capacity' => ['required','integer','min:1'],
            'luggage_capacity' => ['nullable','integer','min:0'],
            'color' => ['nullable','string','max:50'],
            'is_available' => ['sometimes','boolean'],
        ];
        $data = $request->validate($rules);

        $v = new Vehicles();
        $v->fill($data);
        $v->is_available = $request->boolean('is_available');
        $v->save();

        return redirect()->route('admin.vehicles.index')->with('status', __('Saved'));
    }

    public function details(int $id)
    {
        $vehicle = Vehicles::with(['vehicleType','taxiProvider','reservations'])
            ->findOrFail($id);
        return view('admin.vehicles.partials.details', compact('vehicle'));
    }

    public function show(int $id)
    {
        $vehicle = Vehicles::with(['vehicleType','taxiProvider','reservations'])
            ->findOrFail($id);
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function edit(int $id)
    {
        $vehicle = Vehicles::findOrFail($id);
        $types = VehicleType::orderBy('sort_order')->get();
        $providers = TaxiProvider::orderBy('name')->get();
        $drivers = User::orderBy('name')->get();
        $locales = ['tr','en','ru'];
        return view('admin.vehicles.edit', compact('vehicle','types','providers','drivers','locales'));
    }

    public function update(Request $request, int $id)
    {
        $v = Vehicles::findOrFail($id);
        $rules = [
            'vehicle_type_id' => ['required','integer','exists:vehicle_types,id'],
            'taxi_provider_id' => ['nullable','integer','exists:taxi_providers,id'],
            'driver_id' => ['nullable','integer','exists:users,id'],
            'license_plate' => ['required','string','max:50'],
            'brand' => ['required','string','max:100'],
            'model' => ['required','string','max:100'],
            'year' => ['required','integer','min:1900','max:'.date('Y')],
            'seating_capacity' => ['required','integer','min:1'],
            'luggage_capacity' => ['nullable','integer','min:0'],
            'color' => ['nullable','string','max:50'],
            'is_available' => ['sometimes','boolean'],
        ];
        $data = $request->validate($rules);
        $v->fill($data);
        $v->is_available = $request->boolean('is_available');
        $v->save();
        return redirect()->route('admin.vehicles.edit', $v->id)->with('status', __('Updated'));
    }

    public function destroy(int $id)
    {
        $v = Vehicles::findOrFail($id);
        $v->delete();
        return redirect()->route('admin.vehicles.index')->with('status', __('Deleted'));
    }

    public function photos(int $id)
    {
        $vehicle = Vehicles::findOrFail($id);
        return view('admin.vehicles.photos', compact('vehicle'));
    }

    public function storePhotos(Request $request, int $id)
    {
        $vehicle = Vehicles::findOrFail($id);
        $request->validate([
            'gallery' => ['required','array','min:1'],
            'gallery.*' => ['image','mimes:jpg,jpeg,png,webp','max:6144']
        ]);

        $dir = public_path('vehicles');
        if (!is_dir($dir)) { @mkdir($dir, 0775, true); }

        foreach ($request->file('gallery') as $file) {
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $path = 'vehicles/' . $filename;

            $slots = ['image','image2','image3','image4'];
            foreach ($slots as $slot) {
                if (empty($vehicle->{$slot})) {
                    $vehicle->{$slot} = $path;
                    break;
                }
            }
        }

        $vehicle->save();
        return redirect()->route('admin.vehicles.photos', $vehicle->id)->with('status', __('Updated'));
    }

    public function deletePhoto(int $id, string $slot)
    {
        $vehicle = Vehicles::findOrFail($id);
        $slots = ['image','image2','image3','image4'];
        if (!in_array($slot, $slots, true)) {
            abort(404);
        }
        $vehicle->{$slot} = null;
        $vehicle->save();
        return redirect()->route('admin.vehicles.photos', $vehicle->id)->with('status', __('Deleted'));
    }

    public function toggleAvailability(int $id)
    {
        $vehicle = Vehicles::findOrFail($id);
        $vehicle->is_available = !$vehicle->is_available;
        $vehicle->save();
        return back()->with('status', __('Updated'));
    }

    public function assignDriver(Request $request, int $id)
    {
        $vehicle = Vehicles::findOrFail($id);
        $request->validate(['driver_id' => ['required','integer','exists:users,id']]);
        $vehicle->driver_id = (int)$request->input('driver_id');
        $vehicle->save();
        return back()->with('status', __('Updated'));
    }

    public function unassignDriver(int $id)
    {
        $vehicle = Vehicles::findOrFail($id);
        $vehicle->driver_id = null;
        $vehicle->save();
        return back()->with('status', __('Updated'));
    }
}


