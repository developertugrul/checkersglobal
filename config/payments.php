<?php


use Mews\Pos\PosInterface;

return [

    'pos' => [
        // Paket dil ayarı (form/gateway tarafı)
        'lang' => env('POS_LANG', PosInterface::LANG_TR),

        // Yabancı kartlarda Non-3D izni (geriye dönük iki ENV adını da destekleyin)
        'allow_non3d' => env('POS_ALLOW_NON3D', env('POS_ALLOW_NON_3D', false)),

        // İsterseniz akışı zorlayabilirsiniz: '3d_secure' | 'non_secure' | 'auto'
        'payment_model' => env('POS_PAYMENT_MODEL', 'auto'),
    ],

    'garanti' => [
        'merchant_id' => env('GARANTI_MERCHANT_ID'),
        'terminal_id' => env('GARANTI_TERMINAL_ID'),
        'prov_user' => env('GARANTI_PROV_USER'),
        'refund_user' => env('GARANTI_REFUND_USER'),
        'prov_password' => env('GARANTI_PROV_PASSWORD'),
        'refund_password' => env('GARANTI_REFUND_PASSWORD'),
        'store_key' => env('GARANTI_STORE_KEY'),
    ],

];
