<?php

namespace LibraSys\Plugins\BookPlugin;

use Illuminate\Support\ServiceProvider;
use LibraSys\Application\Service\BookAddService;
use LibraSys\Infrastructure\QueryService\BookQueryService;
use LibraSys\Infrastructure\Repository\BookRepository;

class BookPluginServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // プラグイン固有のサービス登録
        $this->app->singleton(BookAddService::class, function ($app) {
            return new BookAddService(
                $app->make(BookRepository::class)
            );
        });

        $this->app->singleton(BookQueryService::class, function ($app) {
            return new BookQueryService();
        });
    }

    public function boot(): void
    {
        // プラグインの初期化処理
    }
}

