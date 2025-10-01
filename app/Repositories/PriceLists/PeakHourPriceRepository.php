<?php
declare(strict_types=1);

namespace App\Repositories\PriceLists;

use App\Models\Destination\PeakHourPrice;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

final class PeakHourPriceRepository extends BaseRepository
{
    protected array $allowedSorts = ['priority', 'id'];
    protected ?int  $cacheTtlSeconds = 120; // kısa TTL
    protected string $cachePrefix = 'peak_repo';

    protected function model(): string
    {
        return PeakHourPrice::class;
    }

    /**
     * Verilen parametrelere uyan EN İYİ tepe saat kaydını döndürür.
     * - Absolute: start_at <= $atUtc <= end_at
     * - Weekly:   weekday/time aralığı (opsiyonel tarih aralığı ile)
     * - Spesifiklik sırası: daha az NULL (daha spesifik) + yüksek priority + id DESC
     */
    public function findApplicable(
        int $fromId,
        int $toId,
        int $vehicleTypeId,
        bool $isRoundTrip,
        ?int $companyId,
        Carbon $atUtc
    ): ?Model {
        $weekday = (int) $atUtc->dayOfWeek; // 0..6
        $time    = $atUtc->format('H:i:s');
        $date    = $atUtc->toDateString();

        $q = $this->query()
            ->where('is_round_trip', $isRoundTrip ? 1 : 0)
            // hedef eşleşmesi (NULL wildcard)
            ->where(function ($w) use ($fromId) {
                $w->whereNull('from_location_id')->orWhere('from_location_id', $fromId);
            })
            ->where(function ($w) use ($toId) {
                $w->whereNull('to_location_id')->orWhere('to_location_id', $toId);
            })
            ->where(function ($w) use ($vehicleTypeId) {
                $w->whereNull('vehicle_type_id')->orWhere('vehicle_type_id', $vehicleTypeId);
            })
            ->when($companyId !== null, function ($w) use ($companyId) {
                $w->where(function ($cw) use ($companyId) {
                    $cw->whereNull('company_id')->orWhere('company_id', $companyId);
                });
            }, function ($w) {
                // company yoksa wildcard (NULL) kayıtları zaten kapsıyoruz
            })
            ->where(function ($w) use ($atUtc, $weekday, $time, $date) {
                // ABSOLUTE
                $w->where(function ($a) use ($atUtc) {
                    $a->where('window_type', 'absolute')
                        ->whereNotNull('start_at')
                        ->whereNotNull('end_at')
                        ->where('start_at', '<=', $atUtc)
                        ->where('end_at',   '>=', $atUtc);
                })
                    // WEEKLY
                    ->orWhere(function ($wk) use ($weekday, $time, $date) {
                        $wk->where('window_type', 'weekly')
                            ->where('weekday', $weekday)
                            ->whereNotNull('time_start')
                            ->whereNotNull('time_end')
                            ->whereRaw('? between time_start and time_end', [$time])
                            // opsiyonel tarih sınırları:
                            ->where(function ($bd) use ($date) {
                                $bd->whereNull('active_from_date')->orWhere('active_from_date', '<=', $date);
                            })
                            ->where(function ($bd) use ($date) {
                                $bd->whereNull('active_to_date')->orWhere('active_to_date', '>=', $date);
                            });
                    });
            });

        // Spesifiklik skoru: NULL olmayan alan sayısı
        // (from,to,vehicle_type,company) => 0..4
        $specificity = "((from_location_id IS NOT NULL) + (to_location_id IS NOT NULL) + (vehicle_type_id IS NOT NULL) + (company_id IS NOT NULL))";

        return $q->orderByDesc('priority')
            ->orderByRaw("{$specificity} DESC")
            ->orderByDesc('id')
            ->first();
    }
}
