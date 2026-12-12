<?php

/*
|--------------------------------------------------------------------------
| Global Image URL Helper
|--------------------------------------------------------------------------
| Works for BOTH kinds of images stored in the DB `image` columns:
|   1) Full external URLs  (e.g. the demo Unsplash images) -> used as-is
|   2) Uploaded file paths  (e.g. "products/abc.jpg")       -> asset('storage/...')
*/
if (!function_exists('img_src')) {
    function img_src($path, $default = null)
    {
        if (empty($path)) {
            return $default;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }
        return asset('storage/' . $path);
    }
}

$app = new Illuminate\Foundation\Application(dirname(__DIR__));
$app->singleton(Illuminate\Contracts\Http\Kernel::class, App\Http\Kernel::class);
$app->singleton(Illuminate\Contracts\Console\Kernel::class, App\Console\Kernel::class);
$app->singleton(Illuminate\Contracts\Debug\ExceptionHandler::class, App\Exceptions\Handler::class);
return $app;
