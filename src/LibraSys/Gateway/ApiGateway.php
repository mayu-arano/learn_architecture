<?php

namespace LibraSys\Gateway;

use LibraSys\ServiceRegistry\ServiceRegistry;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ApiGateway
{
    private ServiceRegistry $serviceRegistry;

    public function __construct(ServiceRegistry $serviceRegistry)
    {
        $this->serviceRegistry = $serviceRegistry;
    }

    public function route(Request $request): JsonResponse
    {
        $path = $request->path();
        $method = $request->method();
        $endpoint = strtoupper($method) . ' ' . $path;

        $serviceInfo = $this->serviceRegistry->getServiceByEndpoint($endpoint);
        
        if (!$serviceInfo) {
            return response()->json(['error' => 'Endpoint not found'], 404);
        }

        $service = $this->serviceRegistry->getService($serviceInfo['service']);
        $handler = $serviceInfo['handler'];

        if (!$service || !method_exists($service, $handler)) {
            return response()->json(['error' => 'Service handler not found'], 500);
        }

        try {
            $result = $service->$handler($request);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
