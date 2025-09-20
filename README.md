# LibraSys - Service-Based Architecture

LibraSysは、サービスベースアーキテクチャを採用した図書管理システムです。

## アーキテクチャ概要

### サービスベースアーキテクチャ
- **独立したサービス**: 機能ごとに独立したサービスとして実装
- **API Gateway**: 全てのリクエストを統一的にルーティング
- **Service Registry**: サービスの登録・管理・発見
- **共有カーネル**: サービス間で共有される基盤コンポーネント

### ディレクトリ構造
```
LibraSys/
├── Gateway/                 # API Gateway
│   ├── ApiGateway.php      # メインゲートウェイ
│   └── ServiceBasedRoutes.php
├── ServiceRegistry/         # サービス登録・管理
│   ├── ServiceRegistry.php
│   └── ServiceBasedServiceProvider.php
├── SharedKernel/           # 共有カーネル
│   ├── Domain/             # 共有ドメインモデル
│   └── Infrastructure/     # 共有インフラ
├── Services/               # サービス群
│   ├── BookService/        # 書籍管理サービス
│   │   ├── BookService.php
│   │   ├── Repository/
│   │   └── QueryService/
│   └── UserService/        # ユーザー管理サービス（将来実装）
└── Infrastructure/         # 共有インフラストラクチャ
    └── EloquentModel/      # データベースモデル
```

## 主要コンポーネント

### 1. API Gateway (Gateway/ApiGateway.php)
- 全APIリクエストの統一エントリーポイント
- サービスへのルーティング
- 認証・認可の統合処理

### 2. Service Registry (ServiceRegistry/ServiceRegistry.php)
- サービスの動的登録・発見
- エンドポイントマッピング
- サービスライフサイクル管理

### 3. サービス層
- **BookService**: 書籍管理の全機能を提供
- **独立性**: 各サービスは独立してデプロイ・スケール可能
- **標準インターフェース**: ServiceInterfaceによる統一API

### 4. 共有カーネル (SharedKernel/)
- **Domain**: サービス間で共有されるドメインモデル
- **Infrastructure**: 共通インフラストラクチャコンポーネント

## 機能

### 書籍管理サービス
- 書籍の作成・更新・削除
- 書籍の検索・一覧取得
- 貸出履歴の管理

## API エンドポイント

### 書籍関連 (BookService)
- `POST /api/books` - 新しい書籍の作成
- `GET /api/books/{id}` - 書籍詳細と貸出履歴の取得
- `GET /api/books` - 書籍一覧の取得
- `PUT /api/books/{id}` - 書籍情報の更新
- `DELETE /api/books/{id}` - 書籍の削除

## セットアップ

1. 依存関係のインストール
```bash
composer install
```

2. データベースのセットアップ
```bash
php artisan migrate
```

3. サーバーの起動
```bash
php artisan serve
```

## 新しいサービスの追加

新しいサービスを追加するには：

1. `LibraSys/Services/` ディレクトリに新しいサービスディレクトリを作成
2. `ServiceInterface` を実装したサービスクラスを作成
3. `ServiceBasedServiceProvider` でサービスを登録
4. 必要に応じて共有ドメインモデルを `SharedKernel/Domain/` に追加

## 設定

サービスの設定は `config/services.php` の `service_based` セクションで管理されます。

## アーキテクチャの利点

- **スケーラビリティ**: サービス単位での独立スケーリング
- **保守性**: 機能ごとの独立した開発・デプロイ
- **拡張性**: 新サービスの容易な追加
- **テスタビリティ**: サービス単位での独立テスト