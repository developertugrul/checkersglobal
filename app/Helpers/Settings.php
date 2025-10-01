<?php

namespace App\Helpers;

use App\Models\Settings\SiteSetting;

class Settings
{
    private static ?SiteSetting $cache = null;

    public static function get(): SiteSetting
    {
        if (!self::$cache) {
            self::$cache = SiteSetting::first() ?? new SiteSetting();
        }
        return self::$cache;
    }
}


