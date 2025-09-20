<?php

namespace LibraSys\Core\Plugin;

class PluginRegistry
{
    private array $plugins = [];
    private array $loadedPlugins = [];

    public function register(PluginInterface $plugin): void
    {
        $pluginName = $plugin->getName();
        
        if (isset($this->plugins[$pluginName])) {
            throw new \RuntimeException("Plugin '{$pluginName}' is already registered");
        }

        $this->plugins[$pluginName] = $plugin;
    }

    public function load(string $pluginName): void
    {
        if (!isset($this->plugins[$pluginName])) {
            throw new \RuntimeException("Plugin '{$pluginName}' is not registered");
        }

        $plugin = $this->plugins[$pluginName];
        
        // 依存関係のチェック
        foreach ($plugin->getDependencies() as $dependency) {
            if (!isset($this->loadedPlugins[$dependency])) {
                throw new \RuntimeException("Plugin '{$pluginName}' depends on '{$dependency}' which is not loaded");
            }
        }

        $this->loadedPlugins[$pluginName] = $plugin;
    }

    public function getPlugin(string $pluginName): ?PluginInterface
    {
        return $this->loadedPlugins[$pluginName] ?? null;
    }

    public function getPlugins(): array
    {
        return $this->loadedPlugins;
    }

    public function isLoaded(string $pluginName): bool
    {
        return isset($this->loadedPlugins[$pluginName]);
    }

    public function unload(string $pluginName): void
    {
        unset($this->loadedPlugins[$pluginName]);
    }
}

