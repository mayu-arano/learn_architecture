<?php

namespace LibraSys\Core;

use Illuminate\Support\ServiceProvider;
use LibraSys\Core\Plugin\PluginRegistry;
use LibraSys\Plugins\BookPlugin\BookPlugin;
use LibraSys\Plugins\BookPlugin\BookPluginServiceProvider;

class MicroKernelServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // マイクロカーネルの登録
        $this->app->singleton(Kernel::class, function ($app) {
            return new Kernel();
        });

        $this->app->singleton(PluginRegistry::class, function ($app) {
            return new PluginRegistry();
        });

        // ファサード用のバインディング
        $this->app->singleton('plugin.registry', function ($app) {
            return $app->make(PluginRegistry::class);
        });

        // プラグインの登録
        $this->registerPlugins();
    }

    public function boot(): void
    {
        // プラグインの読み込みと初期化
        $this->loadPlugins();
    }

    private function registerPlugins(): void
    {
        $kernel = $this->app->make(Kernel::class);
        
        // 書籍プラグインの登録
        $kernel->registerPlugin(new BookPlugin());
        
        // 他のプラグインもここで登録
    }

    private function loadPlugins(): void
    {
        $kernel = $this->app->make(Kernel::class);
        
        // プラグインの読み込み
        $kernel->getPluginRegistry()->load('book');
        
        // プラグインの初期化
        $kernel->boot();
        
        // ルートの登録
        $this->registerPluginRoutes($kernel);
    }

    private function registerPluginRoutes(Kernel $kernel): void
    {
        $routes = $kernel->getRoutes();
        
        foreach ($routes as $route) {
            $method = strtolower($route['method']);
            $uri = $route['uri'];
            $action = $route['action'];
            $middleware = $route['middleware'] ?? [];
            
            \Route::$method($uri, $action)->middleware($middleware);
        }
    }
}
