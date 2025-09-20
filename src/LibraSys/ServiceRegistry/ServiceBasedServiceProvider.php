<?php

namespace LibraSys\ServiceRegistry;

use Illuminate\Support\ServiceProvider;
use LibraSys\ServiceRegistry\ServiceRegistry;
use LibraSys\Gateway\ApiGateway;
use LibraSys\Services\BookService\BookService;
use LibraSys\Services\BookService\Repository\BookRepository;
use LibraSys\Services\BookService\QueryService\BookQueryService;

class ServiceBasedServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ServiceRegistryをシングルトンとして登録
        $this->app->singleton(ServiceRegistry::class, function () {
            return new ServiceRegistry();
        });

        // ApiGatewayを登録
        $this->app->singleton(ApiGateway::class, function ($app) {
            return new ApiGateway($app->make(ServiceRegistry::class));
        });

        // BookServiceの依存関係を登録
        $this->app->bind(BookRepository::class, function () {
            return new BookRepository();
        });

        $this->app->bind(BookQueryService::class, function () {
            return new BookQueryService();
        });

        $this->app->bind(BookService::class, function ($app) {
            return new BookService(
                $app->make(BookRepository::class),
                $app->make(BookQueryService::class)
            );
        });
    }

    public function boot(): void
    {
        $serviceRegistry = $this->app->make(ServiceRegistry::class);
        
        // サービスを登録
        $bookService = $this->app->make(BookService::class);
        $serviceRegistry->register($bookService);

        // 全サービスを起動
        $serviceRegistry->bootAllServices();
    }
}
