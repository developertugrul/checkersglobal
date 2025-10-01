<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicles\VehicleType;
use App\Models\Vehicles\VehicleTypeCategory;
use App\Models\Files\Images\PhotoGallery;
use App\Models\Files\Images\VehicleTypePhoto;
use App\Services\Vehicles\VehicleService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleTypesController extends Controller
{
    public function index()
    {
        $types = VehicleType::with(['category','photos'])
            ->withCount(['vehicles','priceLists'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20);
        return view('admin.vehicle_types.index', compact('types'));
    }

    public function create()
    {
        $categories = VehicleTypeCategory::orderBy('name')->get();
        $locales = ['tr','en','ru'];
        return view('admin.vehicle_types.create', compact('categories','locales'));
    }

    public function store(Request $request)
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'vehicle_types_category_id' => ['nullable','integer'],
            'passenger_capacity'        => ['required','integer','min:1'],
            'luggage_capacity'          => ['nullable','integer','min:0'],
            'sort_order'                => ['nullable','integer','min:0'],
            'is_active'                 => ['sometimes','boolean'],
            'icon'                      => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ];
        foreach ($locales as $loc) {
            $rules["name.$loc"] = ['required','string','max:255'];
            $rules["description.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $type = new VehicleType();
        $type->vehicle_types_category_id = $data['vehicle_types_category_id'] ?? null;
        $type->passenger_capacity = (int)$data['passenger_capacity'];
        $type->luggage_capacity = (int)($data['luggage_capacity'] ?? 0);
        $type->sort_order = (int)($data['sort_order'] ?? 0);
        $type->is_active = $request->boolean('is_active');
        $type->setTranslations('name', $data['name']);
        $type->setTranslations('description', $data['description'] ?? []);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $dir = public_path('vehicle-types');
            if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $type->icon = 'vehicle-types/' . $filename;
        }

        $type->save();

        return redirect()->route('admin.vehicle-types.index')->with('status', __('Saved'));
    }

    public function edit($id)
    {
        $type = VehicleType::findOrFail($id);
        $categories = VehicleTypeCategory::orderBy('name')->get();
        $locales = ['tr','en','ru'];
        return view('admin.vehicle_types.edit', compact('type','categories','locales'));
    }

    public function update(Request $request, $id)
    {
        $type = VehicleType::findOrFail($id);
        $locales = ['tr','en','ru'];
        $rules = [
            'vehicle_types_category_id' => ['nullable','integer'],
            'passenger_capacity'        => ['required','integer','min:1'],
            'luggage_capacity'          => ['nullable','integer','min:0'],
            'sort_order'                => ['nullable','integer','min:0'],
            'is_active'                 => ['sometimes','boolean'],
            'icon'                      => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ];
        foreach ($locales as $loc) {
            $rules["name.$loc"] = ['required','string','max:255'];
            $rules["description.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $type->vehicle_types_category_id = $data['vehicle_types_category_id'] ?? null;
        $type->passenger_capacity = (int)$data['passenger_capacity'];
        $type->luggage_capacity = (int)($data['luggage_capacity'] ?? 0);
        $type->sort_order = (int)($data['sort_order'] ?? 0);
        $type->is_active = $request->boolean('is_active');
        $type->setTranslations('name', $data['name']);
        $type->setTranslations('description', $data['description'] ?? []);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $dir = public_path('vehicle-types');
            if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $type->icon = 'vehicle-types/' . $filename;
        }

        $type->save();

        return redirect()->route('admin.vehicle-types.edit', $type->id)->with('status', __('Updated'));
    }

    public function destroy($id)
    {
        $type = VehicleType::findOrFail($id);
        $type->delete();
        return redirect()->route('admin.vehicle-types.index')->with('status', __('Deleted'));
    }

    public function photos($id)
    {
        $type = VehicleType::with(['photos.photoGallery','category'])
            ->withCount(['vehicles','priceLists'])
            ->findOrFail($id);

        $priceLists = \App\Models\Destination\PriceLists::with(['fromLocation','toLocation'])
            ->where('vehicle_type_id', $id)
            ->orderByDesc('id')
            ->limit(200)
            ->get();

        $vehiclesUsed = \App\Models\Vehicles\Vehicles::with(['taxiProvider'])
            ->where('vehicle_type_id', $id)
            ->whereHas('reservations')
            ->orderByDesc('id')
            ->limit(200)
            ->get();

        $vehiclesAvailable = \App\Models\Vehicles\Vehicles::with(['taxiProvider'])
            ->where('vehicle_type_id', $id)
            ->where('is_available', true)
            ->orderByDesc('id')
            ->limit(200)
            ->get();

        return view('admin.vehicle_types.photos', compact('type','priceLists','vehiclesUsed','vehiclesAvailable'));
    }

    public function storePhoto(Request $request, $id)
    {
        $type = VehicleType::findOrFail($id);
        $request->validate([
            'icon' => ['required','image','mimes:jpg,jpeg,png,webp','max:4096']
        ]);
        $file = $request->file('icon');
        $dir = public_path('vehicle-types');
        if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);
        $type->icon = 'vehicle-types/' . $filename;
        $type->save();
        return redirect()->route('admin.vehicle-types.photos', $type->id)->with('status', __('Updated'));
    }

    public function deletePhoto($id, $photoId)
    {
        // For now, handle main icon removal only
        $type = VehicleType::findOrFail($id);
        $type->icon = null;
        $type->save();
        return redirect()->route('admin.vehicle-types.photos', $type->id)->with('status', __('Deleted'));
    }

    public function storeGallery(Request $request, $id)
    {
        $type = VehicleType::findOrFail($id);
        $request->validate([
            'gallery' => ['required','array','min:1'],
            'gallery.*' => ['image','mimes:jpg,jpeg,png,webp','max:6144']
        ]);

        $dir = public_path('photo-galleries');
        if (!is_dir($dir)) { @mkdir($dir, 0775, true); }

        foreach ($request->file('gallery') as $file) {
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            $gallery = new PhotoGallery();
            $gallery->name = pathinfo($filename, PATHINFO_FILENAME);
            $gallery->image = 'photo-galleries/' . $filename;
            $gallery->thumbnail = $gallery->image; // simple fallback
            $gallery->slug = Str::uuid()->toString();
            $gallery->photo_type = 'vehicle_type';
            $gallery->save();

            VehicleTypePhoto::create([
                'vehicle_type_id' => $type->id,
                'photo_gallery_id' => $gallery->id,
                'sort_order' => 0,
            ]);
        }

        return redirect()->route('admin.vehicle-types.photos', $type->id)->with('status', __('Updated'));
    }

    public function deleteGalleryPhoto($id, $galleryId)
    {
        $type = VehicleType::findOrFail($id);
        VehicleTypePhoto::where('vehicle_type_id', $type->id)
            ->where('photo_gallery_id', $galleryId)
            ->delete();
        return redirect()->route('admin.vehicle-types.photos', $type->id)->with('status', __('Deleted'));
    }

    public function toggleVehicleAvailability(VehicleService $vehicleService, $vehicleId)
    {
        $vehicleService->toggleVehicleAvailability((int)$vehicleId);
        return back()->with('status', __('Updated'));
    }

    public function details($id)
    {
        $type = VehicleType::withCount(['vehicles','priceLists'])->with(['photos','category'])->findOrFail($id);
        return view('admin.vehicle_types.partials.details', compact('type'));
    }
}


