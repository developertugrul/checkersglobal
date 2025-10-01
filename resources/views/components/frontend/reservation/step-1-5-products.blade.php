<div class="step-1-5 hidden" id="step-1-5">
    <div class="flex gap-2 items-center justify-between">
        <x-frontend.reservation.reservation-detail-header
            head="{{ __('frontend.extra_services') }}"
            desc="{{ __('frontend.select_extra_services') }}"
        />
        <x-frontend.reservation.reservation-stepper :step="1.5"/>
    </div>

    <div class="py-8">
        <!-- Category Tabs -->
        <div class="mb-8">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <button class="category-tab active border-b-2 border-blue-500 py-2 px-1 text-sm font-medium text-blue-600"
                            data-category="all">
                        {{ __('frontend.all_products') }}
                    </button>
                    @foreach($categories ?? [] as $category)
                        <button class="category-tab border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300"
                                data-category="{{ $category->id }}">
                            {{ $category->getTranslation('name', app()->getLocale()) }}
                        </button>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products ?? [] as $product)
                @php
                    $raw = $product->image ?? null;
                    $imgUrl = null;
                    if ($raw) {
                        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, '/')) {
                            $imgUrl = $raw;
                        } else {
                            try { $imgUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($raw); } catch (\Throwable) { $imgUrl = asset($raw); }
                        }
                    }
                @endphp
                <div class="product-card bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                     data-category="{{ $product->category_id }}">
                    @if($imgUrl)
                        <div class="relative h-40 w-full overflow-hidden">
                            <img src="{{ $imgUrl }}" alt="{{ $product->getTranslation('name', app()->getLocale()) }}" class="absolute inset-0 h-full w-full object-cover" />
                        </div>
                    @endif

                    <!-- Product Info -->
                    <div class="p-4">
                        @php
                            $locale = app()->getLocale();
                            $nameCandidate = method_exists($product,'getAttribute') ? ($product->display_name ?: ($product->name ?? '')) : ($product['display_name'] ?? ($product['name'] ?? ''));
                            $descCandidate = method_exists($product,'getAttribute') ? ($product->display_description ?: ($product->description ?? '')) : ($product['display_description'] ?? ($product['description'] ?? ''));
                            $normalize = function($val, $fallback = '') use ($locale) {
                                if (is_array($val)) {
                                    return (string)($val[$locale] ?? ($val['tr'] ?? ($val['en'] ?? reset($val) ?? $fallback)));
                                }
                                if (is_string($val)) {
                                    $trim = trim($val);
                                    if (strlen($trim) > 0 && ($trim[0] === '[' || $trim[0] === '{')) {
                                        $decoded = json_decode($trim, true);
                                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                            // Array of {language,value}
                                            if (isset($decoded[0]) && is_array($decoded[0]) && array_key_exists('language', $decoded[0])) {
                                                foreach ($decoded as $row) { if (($row['language'] ?? null) === $locale) return (string)($row['value'] ?? $fallback); }
                                                foreach ($decoded as $row) { if (($row['language'] ?? null) === 'tr') return (string)($row['value'] ?? $fallback); }
                                                foreach ($decoded as $row) { if (($row['language'] ?? null) === 'en') return (string)($row['value'] ?? $fallback); }
                                                return (string)($decoded[0]['value'] ?? $fallback);
                                            }
                                            // Associative translation array
                                            return (string)($decoded[$locale] ?? ($decoded['tr'] ?? ($decoded['en'] ?? $fallback)));
                                        }
                                    }
                                    return $val;
                                }
                                return (string)($val ?? $fallback);
                            };
                            $finalName = $normalize($nameCandidate, '');
                            $finalDesc = $normalize($descCandidate, '');
                        @endphp
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            {{ $finalName }}
                        </h3>

                        @if($finalDesc !== '')
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                {{ $finalDesc }}
                            </p>
                        @endif

                        <!-- Price -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-2">
                                @php
                                    $curr = \App\Helpers\CurrencyHelper::getCurrentCurrency();
                                    $base = max(0, ($product->price ?? 0));
                                    $disc = max(0, ($product->discount ?? 0));
                                    $final = max(0, $base - $disc);
                                    $dispFinal = \App\Helpers\CurrencyHelper::convertFromEur($final, $curr);
                                    $dispBase  = \App\Helpers\CurrencyHelper::convertFromEur($base, $curr);
                                @endphp
                                @if(($product->discount ?? 0) > 0)
                                    <span class="text-lg font-bold text-red-600">
                                        {{ \App\Helpers\CurrencyHelper::getCurrencySymbol($curr) }}{{ number_format($dispFinal, 2) }} {{ $curr }}
                                    </span>
                                    <span class="text-sm text-gray-500 line-through">
                                        {{ \App\Helpers\CurrencyHelper::getCurrencySymbol($curr) }}{{ number_format($dispBase, 2) }} {{ $curr }}
                                    </span>
                                @else
                                    <span class="text-lg font-bold text-gray-900">
                                        {{ \App\Helpers\CurrencyHelper::getCurrencySymbol($curr) }}{{ number_format($dispBase, 2) }} {{ $curr }}
                                    </span>
                                @endif
                            </div>

                            @if($product->discount > 0)
                                <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded">
                                    -{{ number_format(($product->discount / $product->price) * 100, 0) }}%
                                </span>
                            @endif
                        </div>

                        <!-- Quantity Selector -->
                        <div class="flex items-center justify-between mb-4">
                            <label class="text-sm font-medium text-gray-700">{{ __('frontend.quantity') }}:</label>
                            <div class="flex items-center space-x-2">
                                <button type="button"
                                        class="quantity-btn-decrease w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-50"
                                        data-product-id="{{ $product->id }}">
                                    <i class="fa-solid fa-minus text-xs"></i>
                                </button>
                                <input type="number"
                                       class="quantity-input w-12 h-8 text-center border border-gray-300 rounded text-sm"
                                       value="0"
                                       min="0"
                                       max="99"
                                       data-product-id="{{ $product->id }}"
                                       data-product-price="{{ \App\Helpers\CurrencyHelper::convertFromEur(max(0, ($product->price ?? 0) - ($product->discount ?? 0)), $curr) }}"
                                       data-product-price-eur="{{ max(0, ($product->price ?? 0) - ($product->discount ?? 0)) }}">
                                <button type="button"
                                        class="quantity-btn-increase w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-50"
                                        data-product-id="{{ $product->id }}">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Add to Cart Button -->
                        <button type="button"
                                class="add-to-cart-btn w-full bg-blue-600 text-white py-2 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed"
                                data-product-id="{{ $product->id }}"
                                data-product-name="{{ $finalName }}"
                                data-product-price="{{ \App\Helpers\CurrencyHelper::convertFromEur(max(0, ($product->price ?? 0) - ($product->discount ?? 0)), $curr) }}"
                                data-product-price-eur="{{ max(0, ($product->price ?? 0) - ($product->discount ?? 0)) }}"
                                disabled>
                            {{ __('frontend.add_to_cart') }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Cart Summary -->
        <div class="mt-8 bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('frontend.cart_summary') }}</h3>

            <div id="cart-items" class="space-y-3 mb-4">
                <!-- Cart items will be dynamically added here -->
                <div class="text-center text-gray-500 py-4">
                    {{ __('frontend.no_items_in_cart') }}
                </div>
            </div>

            <div class="border-t pt-4">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-semibold">{{ __('frontend.total') }}:</span>
                    <span id="cart-total" class="text-lg font-bold text-blue-600">€0.00</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="flex justify-between mt-6">
        <button type="button" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors" onclick="showStep(1)">
            <i class="fa-solid fa-arrow-left mr-2"></i>
            {{ __('frontend.back') }}
        </button>
        <button type="button" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors" onclick="showStep(2)">
            {{ __('frontend.continue') }}
            <i class="fa-solid fa-arrow-right ml-2"></i>
        </button>
    </div>
</div>
