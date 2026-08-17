<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * Get a setting key value from the settings table.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        $setting = Setting::getSetting();

        return data_get($setting, $key, $default);
    }
}
