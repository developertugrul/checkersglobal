<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Mews\Pos\PosInterface;
use Mews\Pos\Factory\AccountFactory;
use Mews\Pos\Factory\PosFactory;
use Symfony\Component\EventDispatcher\EventDispatcher;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind Mews\Pos\PosInterface to a configured Garanti gateway instance
        $this->app->singleton(PosInterface::class, function ($app) {
            $cfg = config('payments.garanti');
            $lang = (string) config('payments.pos.lang', PosInterface::LANG_TR);
            $testMode = (bool) env('POS_TEST_MODE', true);

            $merchantId = (string) ($cfg['merchant_id'] ?? '');
            $terminalId = (string) ($cfg['terminal_id'] ?? '');
            $provUser   = (string) ($cfg['prov_user'] ?? '');
            $provPass   = (string) ($cfg['prov_password'] ?? '');
            $storeKey   = (string) ($cfg['store_key'] ?? '');

            // Determine default payment model
            $paymentModelCfg = (string) config('payments.pos.payment_model', 'auto');
            $model = PosInterface::MODEL_NON_SECURE;
            if ($paymentModelCfg === '3d_secure' || $paymentModelCfg === 'auto') {
                $model = PosInterface::MODEL_3D_SECURE;
            }

            // Create Garanti account using payments.php credentials
            $account = AccountFactory::createGarantiPosAccount(
                'garanti',
                $merchantId,
                $provUser,
                $provPass,
                $terminalId,
                $model,
                $storeKey,
                (string) ($cfg['refund_user'] ?? ''),
                (string) ($cfg['refund_password'] ?? ''),
                $lang
            );

            // Note: Some mews/pos versions don't support setting refund credentials separately

            // Build pos config (banks map) expected by PosFactory
            $posConfig = config('pos');
            if (empty($posConfig) || !is_array($posConfig) || empty($posConfig['banks'])) {
                // Fallback to vendor config if app config not published
                $vendorConfigPath = base_path($testMode
                    ? 'vendor/mews/pos/config/pos_test.php'
                    : 'vendor/mews/pos/config/pos_production.php');
                if (is_file($vendorConfigPath)) {
                    $posConfig = require $vendorConfigPath;
                }
            }
            if (empty($posConfig) || !is_array($posConfig) || empty($posConfig['banks']['garanti'])) {
                // Minimal fallback for Garanti so factory doesn't fail
                $posConfig = [
                    'banks' => [
                        'garanti' => [
                            'name' => 'Garanti',
                            'class' => \Mews\Pos\Gateways\GarantiPos::class,
                            'gateway_endpoints' => [
                                'payment_api' => env('GARANTI_PAYMENT_API', 'https://sanalposprovtest.garantibbva.com.tr/VPServlet'),
                                'gateway_3d'  => env('GARANTI_GATEWAY_3D', 'https://sanalposprovtest.garantibbva.com.tr/servlet/gt3dengine'),
                            ],
                        ],
                    ],
                ];
            }

            // create gateway (expects account, http client, request)
            $dispatcher = new EventDispatcher();
            $pos = PosFactory::createPosGateway($account, $posConfig, $dispatcher);
            $pos->setTestMode($testMode);

            return $pos;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Ensure $page is available for homepage view even if controller forgets to pass it
        View::composer('welcome', function ($view) {
            $data = $view->getData();
            if (!array_key_exists('page', $data)) {
                $page = \App\Models\CMS\Page::with(['details' => function($q){ $q->orderBy('position'); }])
                    ->where('slug','home')->first();
                $view->with('page', $page);
            }
        });

        // Inject $page for auth views based on path slug (e.g., login, register)
        View::composer(['auth.*'], function ($view) {
            $data = $view->getData();
            if (!array_key_exists('page', $data)) {
                $path = trim((string) request()->path(), '/');
                $slug = explode('/', $path)[0] ?? null;
                $inject = null;
                if ($slug) {
                    $inject = \App\Models\CMS\Page::with(['details' => function($q){ $q->orderBy('position'); }])
                        ->where('slug', $slug)->first();
                }
                $view->with('page', $inject);
            }
        });
        // Blade directives for EUR-based conversion
        Blade::directive('eur', function ($expression) {
            return <<<'PHP'
<?php
    [$_a, $_c, $_d] = array_pad(explode(',', (string)($expression), 3), 3, null);
    $_a = (float) trim((string) $_a, " \t\n\r\0\x0B");
    $_c = trim((string) $_c, " \t\n\r\0\x0B'\"");
    $_d = is_null($_d) ? 2 : (int) trim((string) $_d);
    echo number_format(\App\Helpers\CurrencyHelper::convertFromEur($_a, $_c), $_d);
?>
PHP;
        });

        Blade::directive('eurf', function ($expression) {
            return <<<'PHP'
<?php
    [$_a, $_c, $_d] = array_pad(explode(',', (string)($expression), 3), 3, null);
    $_a = (float) trim((string) $_a, " \t\n\r\0\x0B");
    $_c = trim((string) $_c, " \t\n\r\0\x0B'\"");
    $_d = is_null($_d) ? 2 : (int) trim((string) $_d);
    $_val = \App\Helpers\CurrencyHelper::convertFromEur($_a, $_c);
    echo \App\Helpers\CurrencyHelper::getCurrencySymbol($_c) . number_format($_val, $_d);
?>
PHP;
        });
    }
}
