<?php

namespace LibraSys\Gateway;

use Illuminate\Support\Facades\Route;
use LibraSys\Gateway\ApiGateway;

class ServiceBasedRoutes
{
    public static function register(): void
    {
        // API Gatewayを通じてすべてのAPIリクエストをルーティング
        Route::prefix('api')->group(function () {
            Route::any('{any}', function () {
                $gateway = app(ApiGateway::class);
                return $gateway->route(request());
            })->where('any', '.*');
        });
    }
}
