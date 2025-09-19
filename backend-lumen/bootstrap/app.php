<?php

require_once __DIR__.'/../vendor/autoload.php';

(new Laravel\Lumen\Bootstrap\LoadEnvironmentVariables(
    dirname(__DIR__)
))->bootstrap();

date_default_timezone_set(env('APP_TIMEZONE', 'UTC'));

$app = new Laravel\Lumen\Application(dirname(__DIR__));

$app->withFacades();
$app->withEloquent();

$app->configure('database');

/**
 * Bind the kernels so Artisan works.
 */
$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

/**
 * Providers we need.
 */
$app->register(Illuminate\Database\MigrationServiceProvider::class);
$app->register(Illuminate\Redis\RedisServiceProvider::class);

/**
 * Route middleware (JWT).
 */
$app->routeMiddleware([
    'auth' => App\Http\Middleware\JwtMiddleware::class,
]);

/**
 * Routes.
 */
$app->router->group([
    'namespace' => 'App\Http\Controllers',
], function ($router) {
    require __DIR__.'/../routes/web.php';
});

return $app;
