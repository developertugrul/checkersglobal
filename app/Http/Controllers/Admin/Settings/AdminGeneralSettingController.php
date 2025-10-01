<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use JsonException;

class AdminGeneralSettingController extends Controller
{
    public function generalSetting()
    {
        $destinations = $this->getPaginatedDestinations();

        return view('admin.settings.general', compact('destinations'));
    }

    /**
     * 1) İndeksli `name_sort` ile paginate (boundary YOK)
     * 2) Aktif sayfanın ID'leri için boundary'yi ikinci, hafif sorguda çek
     * 3) İsim ve boundary JSON'larını decode et
     */
    private function getPaginatedDestinations(): LengthAwarePaginator
    {
        $perPage = (int) request('per_page', 25);
        $perPage = max(1, min(100, $perPage));

        // A. Sıralama — name_sort indeksini kullan
        $page = DB::table('destinations')
            ->select('id', 'name', 'slug', 'osm_id', 'osm_type', 'description', 'latitude', 'longitude')
            ->orderBy('name_sort')
            ->paginate($perPage);

        // B. Aktif sayfanın ID'leri
        $ids = collect($page->items())->pluck('id');
        if ($ids->isEmpty()) {
            return $page->through(fn ($d) => $this->decodeName($d));
        }

        // C. Boundary'leri tek seferde çek (yalnızca aktif sayfa)
        $boundaries = DB::table('destinations')
            ->select('id', DB::raw('ST_AsGeoJSON(boundary) as boundary'))
            // Gerekirse sadeleştirme: ->select('id', DB::raw('ST_AsGeoJSON(ST_Simplify(boundary, 0.0005)) as boundary'))
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        // D. Decode + merge
        return $page->through(function ($d) use ($boundaries) {
            $d = $this->decodeName($d);

            $b = $boundaries->get($d->id);
            if ($b && is_string($b->boundary)) {
                try {
                    $d->boundary = json_decode($b->boundary, true, 512, JSON_THROW_ON_ERROR);
                } catch (JsonException $e) {
                    $d->boundary = null;
                }
            } else {
                $d->boundary = null;
            }

            return $d;
        });
    }

    private function decodeName(object $destination): object
    {
        if (is_string($destination->name)) {
            try {
                $decoded = json_decode($destination->name, true, 512, JSON_THROW_ON_ERROR);
                if (is_array($decoded)) {
                    $destination->name = $decoded;
                }
            } catch (JsonException $e) {
                // string olarak bırak
            }
        }
        return $destination;
    }
}
