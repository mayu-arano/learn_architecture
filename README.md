# Laravel Micro Kernel Architecture - LibraSys

図書館管理システム（LibraSys）をマイクロカーネルアーキテクチャで実装したLaravelプロジェクトです。

## 🏗️ アーキテクチャ概要

このプロジェクトは**マイクロカーネルアーキテクチャ**を採用しており、以下の特徴があります：

- **コア機能**: 最小限の基本機能のみを提供
- **プラグイン機能**: 動的に機能を追加・削除可能
- **疎結合**: プラグイン間の依存関係を最小化
- **拡張性**: 新しい機能をプラグインとして簡単に追加

## 📁 ディレクトリ構成

```
src/
├── LibraSys/
│   ├── Core/                           # マイクロカーネルコア
│   │   ├── Kernel.php                  # メインカーネル
│   │   ├── MicroKernelServiceProvider.php
│   │   └── Plugin/
│   │       ├── PluginInterface.php     # プラグイン契約
│   │       └── PluginRegistry.php      # プラグイン管理
│   ├── Plugins/                        # プラグイン群
│   │   └── BookPlugin/                 # 書籍管理プラグイン
│   │       ├── BookPlugin.php
│   │       └── BookPluginServiceProvider.php
│   ├── Domain/                         # ドメイン層
│   ├── Application/                    # アプリケーション層
│   ├── Infrastructure/                 # インフラ層
│   └── UI/                            # UI層
```

## 🔌 プラグインシステム

### プラグインの作成方法

1. **プラグインクラスの作成**
```php
namespace LibraSys\Plugins\YourPlugin;

use LibraSys\Core\Plugin\PluginInterface;

class YourPlugin implements PluginInterface
{
    public function getName(): string
    {
        return 'your-plugin';
    }

    public function getVersion(): string
    {
        return '1.0.0';
    }

    public function boot(): void
    {
        // 初期化処理
    }

    public function getRoutes(): array
    {
        return [
            [
                'method' => 'GET',
                'uri' => '/your-endpoint',
                'action' => [YourController::class, 'method'],
                'middleware' => ['api']
            ]
        ];
    }

    public function getDependencies(): array
    {
        return []; // 依存プラグイン
    }
}
```

2. **サービスプロバイダーの作成**
```php
namespace LibraSys\Plugins\YourPlugin;

use Illuminate\Support\ServiceProvider;

class YourPluginServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // サービス登録
    }

    public function boot(): void
    {
        // 初期化処理
    }
}
```

3. **設定ファイルへの追加**
```php
// config/app.php
'providers' => [
    // ...
    LibraSys\Plugins\YourPlugin\YourPluginServiceProvider::class,
],

// config/plugins.php
'enabled_plugins' => [
    'your-plugin' => true,
],
```

## 🛠️ コマンド

### プラグイン管理コマンド

```bash
# プラグイン一覧表示
php artisan plugin:list

# プラグイン有効化
php artisan plugin:enable book

# プラグイン無効化
php artisan plugin:disable book
```

## 🚀 セットアップ

### 1. 環境構築
```bash
# Docker環境の起動
docker-compose up -d

# 依存関係のインストール
composer install

# 環境変数の設定
cp .env.example .env

# アプリケーションキーの生成
php artisan key:generate

# データベースマイグレーション
php artisan migrate

# データベースシーディング
php artisan db:seed
```

### 2. アプリケーション起動
```bash
# 開発サーバー起動
php artisan serve

# または Docker環境を使用
# http://localhost:8000
```

## 📚 API エンドポイント

### 書籍管理（Book Plugin）

- `GET /api/books` - 書籍と貸出履歴の取得
- `POST /api/book` - 書籍の追加

## 🔧 開発ガイド

### 新しいプラグインの追加

1. `LibraSys/Plugins/` 配下にプラグインディレクトリを作成
2. `PluginInterface` を実装したプラグインクラスを作成
3. サービスプロバイダーを作成
4. 設定ファイルに登録
5. ルートとコントローラーを実装

### プラグインの依存関係

プラグイン間の依存関係は `getDependencies()` メソッドで定義し、カーネルが自動的に依存関係を解決します。

## 🧪 テスト

```bash
# テスト実行
php artisan test

# 特定のテストファイル実行
php artisan test tests/Feature/BookTest.php
```

## 📝 ライセンス

MIT License

## 🤝 コントリビューション

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request
