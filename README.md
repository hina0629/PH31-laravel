# Laravel 開発環境（Docker）

`PH31/laravel` 用の独立した Docker 環境です（PHP 8.4 / Composer 2 / SQLite / Node.js 22）。

## 1. コンテナの起動・停止

> ⚠️ 以前の `PH31/docker-compose.yml` が起動中だとポート `8000` が競合するので、先に `PH31/` で `docker compose down` しておいてください。

```bash
cd laravel

# 初回（または Dockerfile 変更時）はビルド付きで起動
docker compose up -d --build

# 2回目以降の起動
docker compose up -d

# 停止
docker compose down
```

## 2. コンテナに入って作業する

コマンドはすべてコンテナ内で実行します。

```bash
docker compose exec app bash
```

コンテナ内で環境確認：

```bash
php -v
composer -V
node -v
```

## 3. プロジェクト作成（03_laravel_project.pdf の手順）

コンテナ内（`/workspace`）で実行します：

```bash
# Laravel プロジェクト作成
composer create-project laravel/laravel backend-laravel

# 作成したフォルダへ移動
cd backend-laravel

# バージョン確認
php artisan -V

# アプリケーションキー生成（確認用）
php artisan key:generate
```

## 4. 開発サーバーの起動

### `php artisan serve` だけ使う場合
`docker-compose.yml` で `SERVER_HOST=0.0.0.0` を設定済みなので、PDF 通りそのまま実行できます。

```bash
php artisan serve
```

（※もし `127.0.0.1` で起動してしまった場合は `php artisan serve --host=0.0.0.0 --port=8000` を使用してください）

ブラウザで <http://localhost:8000> を開くと Laravel のトップ画面が表示されます。停止は `Ctrl + C`。

### `composer dev` / `php artisan dev` を使う場合
フロントエンド（Vite）も同時に起動する場合、Vite をコンテナ外から見えるように `vite.config.js` の `server` に `host: true` を設定しておくと安定します。

```bash
composer dev
```
