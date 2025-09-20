<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use LibraSys\Core\Kernel;

class PluginEnableCommand extends Command
{
    protected $signature = 'plugin:enable {name}';
    protected $description = 'Enable a plugin';

    public function handle(Kernel $kernel): int
    {
        $pluginName = $this->argument('name');
        $registry = $kernel->getPluginRegistry();

        try {
            $registry->load($pluginName);
            $this->info("Plugin '{$pluginName}' has been enabled successfully.");
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Failed to enable plugin '{$pluginName}': " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

