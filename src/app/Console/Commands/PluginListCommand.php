<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use LibraSys\Core\Kernel;

class PluginListCommand extends Command
{
    protected $signature = 'plugin:list';
    protected $description = 'List all registered and loaded plugins';

    public function handle(Kernel $kernel): int
    {
        $registry = $kernel->getPluginRegistry();
        $plugins = $registry->getPlugins();

        $this->info('Registered Plugins:');
        $this->table(
            ['Name', 'Version', 'Status'],
            collect($plugins)->map(function ($plugin, $name) use ($registry) {
                return [
                    $name,
                    $plugin->getVersion(),
                    $registry->isLoaded($name) ? 'Loaded' : 'Not Loaded'
                ];
            })->toArray()
        );

        return Command::SUCCESS;
    }
}

