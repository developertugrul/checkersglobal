<?php

namespace App\Livewire\Reservation;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Services\Products\ProductService;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Vehicles\VehicleTypeCategory;

class Wizard extends Component
{
    public string $step = '1';
    public bool $showModal = false;

    // Step 1 (search) state
    public ?string $from = null;
    public ?string $to = null;
    public ?string $date = null;
    public int $passenger = 1;

    // Autocomplete details
    public ?string $fromPlaceId = null;
    public ?float $fromLat = null;
    public ?float $fromLng = null;
    public ?string $toPlaceId = null;
    public ?float $toLat = null;
    public ?float $toLng = null;

    // Step 1 results
    public array $vehicleCategories = [];
    public array $vehicles = [];
    public ?int $selectedVehicleId = null;
    public ?float $selectedVehiclePrice = null;
    public ?string $selectedVehicleCurrency = null;
    public ?string $selectedVehicleName = null;
    public ?bool $paymentSuccess = null;
    public ?string $paymentMessage = null;

    // UI state
    public bool $canContinue = false;

    // Step 1.5 (products)
    public array $productCategories = [];
    public array $products = [];
    public array $cart = [];

    // Step 2 (booking details)
    public array $booking = [
        'first_name' => '',
        'last_name' => '',
        'email' => '',
        'phone' => '',
        'notes' => '',
        'flight_code' => '',
        'return_date' => '',
        'return_time' => '',
    ];

    // Step 3 summary is derived

    // Step 4 (payment)
    public array $card = [
        'holder' => '',
        'number' => '',
        'expiry_month' => '',
        'expiry_year' => '',
        'cvv' => '',
    ];

    // Server-created reservation reference prior to payment
    public ?int $reservationId = null;
    public bool $isRoundTrip = false;

    public function mount(): void
    {
        // Livewire v3: rely on entangled state instead of browser events
        $this->loadVehicleCategories();
        $this->recomputeCanContinue();
    }

    public function render()
    {
        return view('livewire.reservation.wizard');
    }

    public function goToStep(string $step): void
    {
        $normalized = $step === '1.5' || $step === '1-5' ? '1.5' : $step;
        $allowed = ['1', '1.5', '2', '3', '4'];
        if (!in_array($normalized, $allowed, true)) {
            return;
        }
        $this->step = $normalized;

        // Lazy-load data when entering specific steps
        if ($this->step === '1.5') {
            $this->loadProducts();
        }
    }

    public function next(): void
    {
        $order = ['1', '1.5', '2', '3', '4'];
        $idx = array_search($this->step, $order, true);
        if ($idx === false) return;
        if ($idx < count($order) - 1) {
            $this->goToStep($order[$idx + 1]);
        }
    }

    public function updated($name): void
    {
        $this->recomputeCanContinue();
    }

    public function back(): void
    {
        $order = ['1', '1.5', '2', '3', '4'];
        $idx = array_search($this->step, $order, true);
        if ($idx === false) return;
        if ($idx > 0) {
            $this->goToStep($order[$idx - 1]);
        }
    }

    public function selectVehicle(int $vehicleId): void
    {
        $this->selectedVehicleId = $vehicleId;
        // Advance to products step within modal
        $this->goToStep('1.5');
    }

    public function continueFromSearch(): void
    {
        $this->validate([
            'from' => 'required|string|min:3',
            'to' => 'required|string|min:3',
            'date' => 'required|string',
            'passenger' => 'required|integer|min:1|max:20',
            'fromLat' => 'required|numeric',
            'fromLng' => 'required|numeric',
            'toLat' => 'required|numeric',
            'toLng' => 'required|numeric',
        ]);
        $this->loadQuotes();
        $this->showModal = true;
        // Stay on step '1' in modal to list vehicles & prices, then proceed to 1.5
        $this->step = '1';
    }

    protected function recomputeCanContinue(): void
    {
        $this->canContinue = (
            !empty($this->date)
            && (int)$this->passenger >= 1
            && !empty($this->fromPlaceId)
            && !empty($this->toPlaceId)
            && is_numeric($this->fromLat)
            && is_numeric($this->fromLng)
            && is_numeric($this->toLat)
            && is_numeric($this->toLng)
        );
    }

    public function incrementPassenger(): void
    {
        $this->passenger = min(20, (int)$this->passenger + 1);
    }

    public function decrementPassenger(): void
    {
        $this->passenger = max(1, (int)$this->passenger - 1);
    }

    protected function loadQuotes(): void
    {
        try {
            // Convert date to ISO with default 12:00 and +03:00
            $iso = null;
            if (!empty($this->date)) {
                $parts = preg_split('/[-\.\/]/', (string)$this->date);
                if (is_array($parts) && count($parts) === 3) {
                    // assume DD-MM-YYYY
                    $iso = sprintf('%s-%s-%sT12:00:00+03:00', $parts[2], $parts[1], $parts[0]);
                }
            }

            $payload = [
                'start_lat' => $this->fromLat,
                'start_lon' => $this->fromLng,
                'end_lat' => $this->toLat,
                'end_lon' => $this->toLng,
                'datetime' => $iso ?: $this->date,
                'passengers' => (int) $this->passenger,
                'is_round_trip' => false,
            ];
            $response = Http::asJson()->post(url('/api/quotes'), $payload);
            if ($response->successful()) {
                $data = $response->json();
                $quotes = $data['quotes'] ?? [];
                // Map quotes to a simplified array used by the wizard
                $this->vehicles = array_map(function ($q) {
                    return [
                        'id' => (int) data_get($q, 'vehicle_type.id'),
                        'name' => (string) data_get($q, 'vehicle_type.name'),
                        'price' => (float) data_get($q, 'effective.price', 0),
                        'currency' => (string) data_get($q, 'effective.currency', 'EUR'),
                        'icon' => data_get($q, 'vehicle_type.icon'),
                        'passenger_capacity' => data_get($q, 'vehicle_type.passenger_capacity'),
                        'category_id' => data_get($q, 'vehicle_type.category_id'),
                    ];
                }, $quotes);
            } else {
                $this->vehicles = [];
            }
        } catch (\Throwable $e) {
            $this->vehicles = [];
        }
    }

    protected function loadProducts(): void
    {
        try {
            /** @var ProductService $service */
            $service = app(ProductService::class);
            $products = $service->getAllActiveProducts();
            $this->products = $products->map(function ($p) {
                $img = $p->image;
                $url = null;
                if ($img) {
                    if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://') || str_starts_with($img, '/')) {
                        $url = $img;
                    } else {
                        try { $url = Storage::disk('public')->url($img); } catch (\Throwable) { $url = asset($img); }
                    }
                }
                return [
                    'id' => (int)$p->id,
                    'name' => (string)$p->getTranslation('name', app()->getLocale()),
                    'price' => (float)$p->price,
                    'image' => $url,
                ];
            })->toArray();

            $this->productCategories = $service->getCategoriesWithProducts();
        } catch (\Throwable $e) {
            $this->products = [];
            $this->productCategories = [];
        }
    }

    protected function loadVehicleCategories(): void
    {
        try {
            if (class_exists(VehicleTypeCategory::class)) {
                /** @var Collection<int,VehicleTypeCategory> $cats */
                $cats = VehicleTypeCategory::query()
                    ->where('active', true)
                    ->orderBy('sort_order')
                    ->get(['id','name','slug','sort_order']);
                $this->vehicleCategories = $cats->map(fn($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'sort_order' => $c->sort_order,
                ])->toArray();
            }
        } catch (\Throwable $e) {
            $this->vehicleCategories = [];
        }
    }

    protected function validateBooking(): void
    {
        $this->validate([
            'from' => 'required|string|min:3',
            'to' => 'required|string|min:3',
            'date' => 'required|string',
            'passenger' => 'required|integer|min:1|max:20',
            'selectedVehicleId' => 'required|integer',
            'booking.first_name' => 'required|string|min:2',
            'booking.last_name' => 'required|string|min:2',
            'booking.email' => 'required|email',
            'booking.phone' => 'required|string|min:5',
        ]);
    }

    protected function validateCard(): void
    {
        $this->validate([
            'card.holder' => 'required|string|min:2',
            'card.number' => 'required|string|min:12',
            'card.expiry_month' => 'required|string|min:1',
            'card.expiry_year' => 'required|string|min:2',
            'card.cvv' => 'required|string|min:3',
        ]);
    }

    protected function calculateTotalAmount(): float
    {
        $vehiclePrice = (float)($this->selectedVehiclePrice ?? 0.0);
        if ($vehiclePrice <= 0 && !empty($this->vehicles)) {
            foreach ($this->vehicles as $v) {
                if ((int)($v['id'] ?? 0) === (int)$this->selectedVehicleId) {
                    $vehiclePrice = (float)($v['price'] ?? 0);
                    break;
                }
            }
        }
        $productsTotal = 0.0;
        foreach ($this->cart as $productId => $qty) {
            $price = 0.0;
            foreach ($this->products as $p) {
                if ((int)($p['id'] ?? 0) === (int)$productId) {
                    $price = (float)($p['price'] ?? 0);
                    break;
                }
            }
            $productsTotal += ((int)$qty) * $price;
        }
        return round($vehiclePrice + $productsTotal, 2);
    }

    protected function buildReservationPayload(): array
    {
        // Build products for API
        $products = [];
        foreach ($this->cart as $productId => $qty) {
            $price = 0.0;
            $name = '';
            foreach ($this->products as $p) {
                if ((int)($p['id'] ?? 0) === (int)$productId) {
                    $price = (float)($p['price'] ?? 0);
                    $name = (string)($p['name'] ?? '');
                    break;
                }
            }
            $products[] = [
                'id' => (int)$productId,
                'name' => $name,
                'price' => $price,
                'quantity' => (int)$qty,
                'total' => $price * (int)$qty,
            ];
        }

        $vehicle = [
            'id' => (int)($this->selectedVehicleId ?? 0),
            'name' => (string)($this->selectedVehicleName ?? ''),
            'price' => (float)($this->selectedVehiclePrice ?? 0),
            'currency' => (string)($this->selectedVehicleCurrency ?? 'EUR'),
        ];

        $passengerName = trim(($this->booking['first_name'] ?? '') . ' ' . ($this->booking['last_name'] ?? ''));

        // API expects split date/time; we only have date, so default time to 12:00
        return [
            'vehicle' => $vehicle,
            'products' => $products,
            'pickup_location' => (string)$this->from,
            'destination_address' => (string)$this->to,
            'transfer_date' => (string)$this->date,
            'transfer_time' => '12:00',
            'is_round_trip' => (bool)$this->isRoundTrip,
            'passenger_name' => $passengerName,
            'passenger_email' => (string)($this->booking['email'] ?? ''),
            'passenger_phone' => (string)($this->booking['phone'] ?? ''),
            'passenger_count' => (int)$this->passenger,
            'from_location' => (string)$this->from,
            'to_location' => (string)$this->to,
            'from_lat' => (float)($this->fromLat ?? 0),
            'from_lng' => (float)($this->fromLng ?? 0),
            'to_lat' => (float)($this->toLat ?? 0),
            'to_lng' => (float)($this->toLng ?? 0),
            'departure_date' => (string)$this->date,
            'user_type' => 'guest',
            'return_date' => (string)($this->booking['return_date'] ?? ''),
            'return_time' => (string)($this->booking['return_time'] ?? ''),
            'flight_code' => (string)($this->booking['flight_code'] ?? ''),
        ];
    }

    public function createReservationPending(): void
    {
        $this->validateBooking();
        try {
            $payload = $this->buildReservationPayload();
            $payload['status'] = 'pending_payment';
            $response = Http::asJson()->post(url('/api/reservations'), $payload);
            if ($response->successful()) {
                $json = $response->json();
                $this->reservationId = (int)($json['reservation']['id'] ?? 0);
            }
        } catch (\Throwable $e) {
            $this->reservationId = null;
        }
    }

    public function startPayment(): void
    {
        $this->validateBooking();
        $this->validateCard();
        if (!$this->reservationId) {
            $this->createReservationPending();
        }
        try {
            $payload = [
                'reservation_id' => $this->reservationId,
                'amount' => $this->calculateTotalAmount(),
                'card' => [
                    'name' => $this->card['holder'] ?? '',
                    'number' => $this->card['number'] ?? '',
                    'month' => $this->card['expiry_month'] ?? '',
                    'year' => $this->card['expiry_year'] ?? '',
                    'cvv' => $this->card['cvv'] ?? '',
                ],
                'installment' => 0,
            ];
            $response = Http::asJson()->post(url('/api/payments/process'), $payload);
            if ($response->successful()) {
                $json = $response->json();
                // 3D Secure path
                if (!empty($json['success']) && ($json['model'] ?? '') === '3D_SECURE' && !empty($json['form'])) {
                    // Build minimal auto-submit HTML form from form data
                    $form = $json['form'];
                    $action = $form['gateway'] ?? ($form['url'] ?? '');
                    $method = strtoupper($form['method'] ?? 'POST');
                    $inputs = $form['inputs'] ?? [];
                    $html = '<form id="auto3d" action="'.htmlspecialchars($action, ENT_QUOTES).'" method="'.htmlspecialchars($method, ENT_QUOTES).'">';
                    foreach ($inputs as $k => $v) {
                        $html .= '<input type="hidden" name="'.htmlspecialchars((string)$k, ENT_QUOTES).'" value="'.htmlspecialchars((string)$v, ENT_QUOTES).'" />';
                    }
                    $html .= '</form>';
                    $this->dispatch('submit-3d-form', html: $html);
                    return;
                }
                // Non-3D success path
                if (!empty($json['success']) && ($json['model'] ?? '') === 'NON_SECURE') {
                    $this->paymentSuccess = true;
                    $this->paymentMessage = __('Payment completed successfully');
                    $this->finalizeReservationSuccess((string)($json['response']['transaction_id'] ?? ''));
                    return;
                }
                // Non-3D failure
                $this->paymentSuccess = false;
                $this->paymentMessage = (string)($json['message'] ?? __('Payment failed. Please try again.'));
            }
        } catch (\Throwable $e) {
            // swallow; UI can show error later
            $this->paymentSuccess = false;
            $this->paymentMessage = __('Payment failed due to a system error.');
        }
    }

    public function finalizeReservationSuccess(string $paymentId): void
    {
        // Optionally update reservation status through API if needed
        // For now, move to summary success UI
        $this->goToStep('3');
    }

    public function addProduct(int $productId): void
    {
        $qty = Arr::get($this->cart, (string)$productId, 0);
        $this->cart[(string)$productId] = $qty + 1;
    }

    public function removeProduct(int $productId): void
    {
        if (!isset($this->cart[(string)$productId])) return;
        $qty = max(0, (int)$this->cart[(string)$productId] - 1);
        if ($qty === 0) {
            unset($this->cart[(string)$productId]);
        } else {
            $this->cart[(string)$productId] = $qty;
        }
    }
}
