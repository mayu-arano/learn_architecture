<?php

use Illuminate\Support\Facades\Route;
use LibraSys\Gateway\ServiceBasedRoutes;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
| Routes are now managed by the Service-Based Architecture through the API Gateway.
| See LibraSys\ServiceRegistry\ServiceBasedServiceProvider for service registration.
|
*/

// Routes are managed by the Service-Based Architecture through API Gateway
ServiceBasedRoutes::register();
