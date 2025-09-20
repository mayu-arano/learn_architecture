<?php

namespace LibraSys\ServiceRegistry;

use LibraSys\SharedKernel\Infrastructure\ServiceInterface;

class ServiceRegistry
{
    private array $services = [];
    private array $serviceEndpoints = [];

    public function register(ServiceInterface $service): void
    {
        $serviceName = $service->getName();
        $this->services[$serviceName] = $service;
        
        // エンドポイントをマッピング
        foreach ($service->getEndpoints() as $endpoint => $handler) {
            $this->serviceEndpoints[$endpoint] = [
                'service' => $serviceName,
                'handler' => $handler
            ];
        }
    }

    public function getService(string $name): ?ServiceInterface
    {
        return $this->services[$name] ?? null;
    }

    public function getAllServices(): array
    {
        return $this->services;
    }

    public function getServiceByEndpoint(string $endpoint): ?array
    {
        return $this->serviceEndpoints[$endpoint] ?? null;
    }

    public function bootAllServices(): void
    {
        foreach ($this->services as $service) {
            $service->boot();
        }
    }
}
