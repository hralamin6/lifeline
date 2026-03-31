<?php

use App\Services\SettingService;
use Illuminate\Support\Facades\App;

if (! function_exists('setting')) {
    /**
     * Get a setting value by key.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return App::make(SettingService::class)->get($key, $default);
    }
}
