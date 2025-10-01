<?php
declare(strict_types=1);

namespace App\Services\PriceList;


use App\Repositories\Destinations\DestinationRepository;
use App\Repositories\PriceLists\PeakHourPriceRepository;
use App\Repositories\PriceLists\PriceListRepository;
use App\Repositories\Vehicles\VehicleTypeRepository;
use Carbon\Carbon;
use RuntimeException;

/**
 * Fiyat sorgulama servisleri.
 *
 * Özellikler:
 * - ID veya Koordinat girişi (from/to)
 * - Tüm araç tipleri için en güncel fiyat listesi
 * - Opsiyonel ters yön fallback (to→from)
 * - Sadece gerekli kolonlar seçilerek performanslı cevap
 */
final readonly class PriceListService
{
    public function __construct(
        private readonly DestinationRepository  $destRepo,
        private readonly PriceListRepository    $priceRepo,
        private readonly VehicleTypeRepository  $vehicleTypeRepo,
        private readonly PeakHourPriceRepository $peakRepo,
    ) {}

    /* ======================
     * Yardımcılar
     * ====================== */

    /**
     * ID ise direkt, değilse koordinattan destinasyon bulur.
     *
     * @param int|array|string $input
     * @return int|null
     */
    private function resolveDestinationId(int|array|string $input): ?int
    {
        // ID
        if (is_int($input) && $input > 0) {
            return $input;
        }

        // "lat,lon"
        if (is_string($input) && str_contains($input, ',')) {
            [$lat, $lon] = array_map('trim', explode(',', $input, 2));
            return $this->destRepo->findContainingPoint((float)$lat, (float)$lon)?->getKey();
        }

        // ['lat'=>..,'lon'=>..] veya [lat, lon]
        if (is_array($input)) {
            $lat = $input['lat'] ?? $input['latitude'] ?? $input[0] ?? null;
            $lon = $input['lon'] ?? $input['longitude'] ?? $input[1] ?? null;

            if ($lat !== null && $lon !== null) {
                return $this->destRepo->findContainingPoint((float)$lat, (float)$lon)?->getKey();
            }
        }

        return null;
    }

    /**
     * Tek tip fiyat (peak override destekli).
     * @param string|\DateTimeInterface|null $at Local TZ string (Europe/Istanbul) veya Carbon. Null ise "şimdi".
     */
    public function getPrice(
        int|array|string $from,
        int|array|string $to,
        int $vehicleTypeId,
        bool $roundTrip = false,
        ?int $companyId = null,
        string|\DateTimeInterface|null $at = null
    ): array {
        $fromId = $this->resolveDestinationId($from);
        $toId   = $this->resolveDestinationId($to);
        if (!$fromId || !$toId) {
            throw new RuntimeException('Geçerli from/to destinasyonu bulunamadı.');
        }
        // Vehicle type kontrolü - BaseRepository'de find metodu yok, findOrFail kullanıyoruz
        try {
            $vehicleType = $this->vehicleTypeRepo->findOrFail($vehicleTypeId);
        } catch (\Exception $e) {
            throw new RuntimeException('Geçerli araç tipi bulunamadı.');
        }

        // Base fiyat (from→to), yoksa reverse
        $record   = $this->priceRepo->findLatest($fromId, $toId, $vehicleTypeId, $roundTrip, $companyId);
        $reversed = false;
        if (!$record) {
            $record   = $this->priceRepo->findLatest($toId, $fromId, $vehicleTypeId, $roundTrip, $companyId);
            $reversed = (bool) $record;
        }

        $price   = $record?->price ?? null;
        $currency= $record?->currency ?? null;
        $peakApplied = false;
        $peakId  = null;

        // Peak override
        $atUtc = $this->toUtc($at);
        if ($record) {
            $peak = $this->peakRepo->findApplicable(
                fromId: $reversed ? $toId : $fromId,
                toId:   $reversed ? $fromId : $toId,
                vehicleTypeId: $vehicleTypeId,
                isRoundTrip:   $roundTrip,
                companyId:     $companyId,
                atUtc:         $atUtc
            );
            if ($peak) {
                $price       = $peak->price;
                $currency    = $peak->currency;
                $peakApplied = true;
                $peakId      = $peak->getKey();
            }
        }

        return [
            'price'            => $price,
            'currency'         => $currency,
            'record'           => $record,
            'peak_applied'     => $peakApplied,
            'peak_id'          => $peakId,
            'from_id'          => $fromId,
            'to_id'            => $toId,
            'vehicle_type_id'  => $vehicleTypeId,
            'reversed'         => $reversed,
            'at_utc'           => $atUtc->toIso8601String(),
        ];
    }

    /**
     * Tüm araç tipleri listesi (peak override destekli).
     */
    public function listPricesForAllVehicleTypes(
        int|array|string $from,
        int|array|string $to,
        bool $roundTrip = false,
        ?int $companyId = null,
        bool $fallbackReverse = true,
        bool $onlyWithPrice = false,
        string|\DateTimeInterface|null $at = null
    ): array {
        $fromId = $this->resolveDestinationId($from);
        $toId   = $this->resolveDestinationId($to);
        if (!$fromId || !$toId) {
            throw new RuntimeException('Geçerli from/to destinasyonu bulunamadı.');
        }

        $vehicleTypes = $this->vehicleTypeRepo->allBasic();
        $direct  = $this->priceRepo->findLatestForAllVehicleTypes($fromId, $toId, $roundTrip, $companyId);
        $reverse = $fallbackReverse
            ? $this->priceRepo->findLatestForAllVehicleTypes($toId, $fromId, $roundTrip, $companyId)
            : collect();

        $items = [];
        $atUtc = $this->toUtc($at);

        foreach ($vehicleTypes as $vt) {
            $vid      = (int) $vt->id;
            $row      = $direct->get($vid);
            $reversed = false;
            if (!$row && $fallbackReverse) {
                $row = $reverse->get($vid);
                $reversed = (bool) $row;
            }

            $price       = $row?->price;
            $currency    = $row?->currency;
            $peakApplied = false;
            $peakId      = null;

            if ($row) {
                $peak = $this->peakRepo->findApplicable(
                    fromId: $reversed ? $toId : $fromId,
                    toId:   $reversed ? $fromId : $toId,
                    vehicleTypeId: $vid,
                    isRoundTrip:   $roundTrip,
                    companyId:     $companyId,
                    atUtc:         $atUtc
                );
                if ($peak) {
                    $price       = $peak->price;
                    $currency    = $peak->currency;
                    $peakApplied = true;
                    $peakId      = $peak->getKey();
                }
            }

            $item = [
                'vehicle_type' => [
                    'id'          => $vid,
                    'name'        => $vt->getAttribute('name'),
                    'description' => $vt->getAttribute('description'),
                ],
                'price'        => $price,
                'currency'     => $currency,
                'record_id'    => $row?->getKey(),
                'reversed'     => $reversed,
                'peak_applied' => $peakApplied,
                'peak_id'      => $peakId,
            ];

            if (!$onlyWithPrice || $item['price'] !== null) {
                $items[] = $item;
            }
        }

        return [
            'from_id'    => $fromId,
            'to_id'      => $toId,
            'round_trip' => $roundTrip,
            'at_utc'     => $atUtc->toIso8601String(),
            'items'      => $items,
        ];
    }

    /* ==== mevcut yardımcılar (resolveDestinationId, ensureVehicleTypeExists) aynen kalsın ==== */

    private function toUtc(string|\DateTimeInterface|null $at): Carbon
    {
        // Giriş yoksa İstanbul "şimdi"
        if ($at === null) {
            return Carbon::now('Europe/Istanbul')->utc();
        }
        if ($at instanceof \DateTimeInterface) {
            return Carbon::instance($at)->setTimezone('Europe/Istanbul')->utc();
        }
        // string parse: Istanbul kabul edip UTC'ye çevir
        return Carbon::parse($at, 'Europe/Istanbul')->utc();
    }
}
