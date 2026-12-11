# COACHTECH お問い合わせフォーム

## 概要
お問い合わせフォーム・管理機能を備えた Laravel アプリケーションです。

## 主な機能
- お問い合わせ登録
- お問い合わせ確認画面
- お問い合わせ一覧表示
- お問い合わせ検索
- お問い合わせ詳細表示
- お問い合わせ削除
- 会員登録
- ログイン
- ログアウト
- タグ管理
- CSV出力
- REST API
- Unit Test
- Feature Test

## バリデーション対応
- お問い合わせフォームのバリデーション実装
- お問い合わせフォームの日本語エラーメッセージ対応
- Fortify（会員登録・ログイン）の日本語バリデーション対応
- 公開APIの日本語バリデーションエラーメッセージ対応

## ER図
![ER図](images/ER_Diagram.png)

## 使用技術
バックエンド
- PHP 8.1
- Laravel 10.10
- Laravel Fortify
- Laravel Sanctum

## データベース
- MySQL 8.4

## 開発環境
- Docker
- Laravel Sail

## フロントエンド
- Blade
- Tailwind CSS
- Vite

## テスト・品質管理
- PHPUnit
- Laravel Pint
- Code Coverage: 75.8%

# 環境構築

## 1. リポジトリの取得

```bash
git clone git@github.com:jun-kubota88/contact-form-app.git
cd contact-form-app
```

## 2. .envファイル作成

```bash
cp .env.example .env
```

.env に以下を追加

```env
WWWUSER=1000
WWWGROUP=1000
```

また、以下のように修正してください。

```env
DB_HOST=mysql
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

## 3. Composerパッケージのインストール

```bash
docker run --rm \
-v $(pwd):/var/www/html \
-w /var/www/html \
laravelsail/php82-composer:latest \
composer install
```

## 4. Dockerコンテナ起動

```bash
docker compose up -d --build
```

## 5. アプリケーションキー生成

```bash
docker compose exec laravel.test php artisan key:generate
```

## 6. マイグレーション・シーディング

```bash
docker compose exec laravel.test php artisan migrate --seed
```

## 7. フロントエンド依存関係インストール

```bash
sail npm install
```

## 8. Vite起動

```bash
sail npm run dev
```

## APIエンドポイント一覧

| Method | Endpoint | 内容 |
|----------|----------|----------|
| GET | /api/v1/contacts | お問い合わせ一覧取得 |
| GET | /api/v1/contacts/{id} | お問い合わせ詳細取得 |
| POST | /api/v1/contacts | お問い合わせ作成 |
| PUT | /api/v1/contacts/{id} | お問い合わせ更新 |
| DELETE | /api/v1/contacts/{id} | お問い合わせ削除 |

## テスト

### テスト実行

```bash
docker compose exec laravel.test php artisan test
```

### カバレッジ確認

```bash
docker compose exec laravel.test php artisan test --coverage
```

**Code Coverage: 75.8%**

## テスト結果
29 Passed
320 Assertions

## シーディングデータ
ログイン用ユーザー

```text
email    : test@example.com
password : password
```

## 動作確認済み機能
お問い合わせ機能
- お問い合わせ登録
- バリデーション
- 確認画面
- サンクスページ
- タグ付き登録
- タグなし登録

管理機能
- 管理者登録
- ログイン
- ログアウト
- 一覧表示
- 詳細表示
- 削除機能
- CSV出力
- 条件検索

タグ管理
- タグ作成
- タグ編集
- タグ削除
- 重複チェック
- 文字数チェック

API
AP01 お問い合わせ一覧取得API
- GET /api/v1/contacts
- お問い合わせ一覧を取得
- category_id パラメータによるカテゴリ絞り込みに対応

AP02 お問い合わせ詳細取得API
- GET /api/v1/contacts/{id}
- 指定したお問い合わせの詳細情報を取得

AP03 お問い合わせ登録API
- POST /api/v1/contacts
- お問い合わせ情報を登録
- バリデーション対応

AP04 お問い合わせ更新API
- PUT /api/v1/contacts/{id}
- 指定したお問い合わせ情報を更新

AP05 お問い合わせ削除API
- DELETE /api/v1/contacts/{id}
- 指定したお問い合わせ情報を削除

## 動作確認URL

- アプリケーション
  - http://localhost

- phpMyAdmin
  - http://localhost:8080

## 確認事項

お問い合わせ確認画面の「修正」ボタンについて、機能要件では入力内容を保持した状態で入力画面へ戻る仕様となっています。

実機確認を行った結果、配布された confirm.blade.php の history.back() による遷移では入力内容が保持されないことを確認しました。

要件との差異として認識していますが、配布された Blade ファイルの実装を維持しています。

## 作成者
久保田 淳一
