<?php

namespace LibraSys\Core\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static void register(\LibraSys\Core\Plugin\PluginInterface $plugin)
 * @method static void load(string $pluginName)
 * @method static void unload(string $pluginName)
 * @method static bool isLoaded(string $pluginName)
 * @method static \LibraSys\Core\Plugin\PluginInterface|null getPlugin(string $pluginName)
 * @method static array getPlugins()
 * 
 * @see \LibraSys\Core\Plugin\PluginRegistry
 */
class Plugin extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'plugin.registry';
    }
}

