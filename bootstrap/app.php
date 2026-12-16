<?php

/*
|--------------------------------------------------------------------------
| Global Image URL Helper
|--------------------------------------------------------------------------
| Works for ALL kinds of image values stored in the DB `image` columns:
|   1) Full external URLs  (e.g. https://images.unsplash.com/...) -> used as-is
|   2) Demo assets         (e.g. "demo/villa.jpg")               -> asset('demo/...')
|   3) Public root assets  (e.g. "logo.svg", "hero-house.svg")    -> asset(...)
|   4) Uploaded file paths (e.g. "products/abc.jpg")              -> asset('storage/...')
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
        if (str_starts_with($path, 'demo/')) {
            return asset($path);
        }
        // root-level public assets shipped with the repo (logo.svg, hero-house.svg, ...)
        if (preg_match('#^[a-z0-9._-]+\.(svg|png|jpe?g|gif|webp|ico)$#i', $path)) {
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
