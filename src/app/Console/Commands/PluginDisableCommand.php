<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use LibraSys\Core\Kernel;

class PluginDisableCommand extends Command
{
    protected $signature = 'plugin:disable {name}';
    protected $description = 'Disable a plugin';

    public function handle(Kernel $kernel): int
    {
        $pluginName = $this->argument('name');
        $registry = $kernel->getPluginRegistry();

        if (!$registry->isLoaded($pluginName)) {
            $this->warn("Plugin '{$pluginName}' is not currently loaded.");
            return Command::SUCCESS;
        }

        try {
            $registry->unload($pluginName);
            $this->info("Plugin '{$pluginName}' has been disabled successfully.");
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Failed to disable plugin '{$pluginName}': " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

