<?php

namespace LibraSys\Plugins\BookPlugin;

use LibraSys\Core\Plugin\PluginInterface;
use LibraSys\Application\Service\BookAddService;
use LibraSys\Infrastructure\QueryService\BookQueryService;
use LibraSys\UI\Controllers\BookController;

class BookPlugin implements PluginInterface
{
    public function getName(): string
    {
        return 'book';
    }

    public function getVersion(): string
    {
        return '1.0.0';
    }

    public function boot(): void
    {
        // プラグインの初期化処理
        // 必要に応じてサービスプロバイダーの登録などを行う
    }

    public function getRoutes(): array
    {
        return [
            [
                'method' => 'GET',
                'uri' => '/books',
                'action' => [BookController::class, 'getBookWithRentalHistories'],
                'middleware' => ['api']
            ],
            [
                'method' => 'POST',
                'uri' => '/book',
                'action' => [BookController::class, 'postBook'],
                'middleware' => ['api']
            ]
        ];
    }

    public function getDependencies(): array
    {
        return [];
    }
}

