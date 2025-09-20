<?php

namespace LibraSys\Core\Plugin;

interface PluginInterface
{
    public function getName(): string;
    public function getVersion(): string;
    public function boot(): void;
    public function getRoutes(): array;
    public function getDependencies(): array;
}

