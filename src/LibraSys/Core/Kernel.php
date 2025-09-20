<?php

namespace LibraSys\Core;

use LibraSys\Core\Plugin\PluginInterface;
use LibraSys\Core\Plugin\PluginRegistry;

class Kernel
{
    private PluginRegistry $pluginRegistry;

    public function __construct()
    {
        $this->pluginRegistry = new PluginRegistry();
    }

    public function registerPlugin(PluginInterface $plugin): void
    {
        $this->pluginRegistry->register($plugin);
    }

    public function getPluginRegistry(): PluginRegistry
    {
        return $this->pluginRegistry;
    }

    public function boot(): void
    {
        // プラグインの初期化処理
        foreach ($this->pluginRegistry->getPlugins() as $plugin) {
            $plugin->boot();
        }
    }

    public function getRoutes(): array
    {
        $routes = [];
        foreach ($this->pluginRegistry->getPlugins() as $plugin) {
            $routes = array_merge($routes, $plugin->getRoutes());
        }
        return $routes;
    }
}

