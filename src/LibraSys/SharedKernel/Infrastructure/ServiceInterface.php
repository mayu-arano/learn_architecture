<?php

namespace LibraSys\SharedKernel\Infrastructure;

interface ServiceInterface
{
    /**
     * サービス名を取得
     */
    public function getName(): string;

    /**
     * サービスのバージョンを取得
     */
    public function getVersion(): string;

    /**
     * サービスの初期化
     */
    public function boot(): void;

    /**
     * サービスが提供するエンドポイントを取得
     */
    public function getEndpoints(): array;
}
