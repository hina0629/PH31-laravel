# Laravel 開発環境（Docker）

`docs/04_laravel_project.pdf` の Docker 構成に合わせた、`PH31/laravel` 用の開発環境です。

## コンテナ構成

| サービス | イメージ / ベース | 役割 | ポート |
| :--- | :--- | :--- | :--- |
| `web` | `nginx:alpine` | Web サーバー（常時起動して Laravel を公開） | `8000` → `80` |
| `app` | `php:8.5-fpm`（Composer 2 / SQLite / Node.js 22） | Laravel（PHP）の実行・コマンド作業用（ユーザー: `dev`） | `9000`（内部） |
| `node` | `node:22-alpine` | Vite 開発サーバー（CSS / JS ビルド用・必要なときだけ起動） | `5173` → `5173` |

- パソコン上の `backend-laravel/` フォルダが、各コンテナの `/var/www/html` にマウントされます。
- **`docker compose` コマンドはホスト（パソコン）のターミナル**、**`php` / `composer` / `npm` コマンドは `app` コンテナ内**で実行します。

---

## 1. コンテナの起動・停止

> ⚠️ 以前のコンテナや `PH31/docker-compose.yml` がポート `8000` を使っている場合は、先に停止（`docker compose down`）してください。

```bash
# 初回（または Dockerfile 変更時）はビルド付きで起動
docker compose up -d --build

# 2回目以降の起動
docker compose up -d

# 起動状態の確認
docker compose ps

# 停止（node コンテナも含めて停止）
docker compose --profile node down
```

起動後、ブラウザで <http://localhost:8000> を開くと Laravel の画面が表示されます。  
**`web` コンテナ（Nginx）が常時動いているため、`php artisan serve` は不要です。**

---

## 2. `app` コンテナに入って作業する（`php` / `artisan` / `composer` / `npm`）

ホストのターミナルで `app` コンテナに入ります。

```bash
docker compose exec app bash
```

プロンプトが `dev@xxxxxxxxxxxx:/var/www/html$` に変わればコンテナ内です。  
すでに `backend-laravel/` の中（`/var/www/html`）にいるので、そのままコマンドを実行できます。

```bash
# 環境確認
php -v
php artisan -V
composer -V
node -v

# よく使うコマンド例
php artisan migrate
php artisan make:controller RecipeController
npm install
```

（コンテナから抜けるときは `exit`）

---

## 3. Vite（Tailwind CSS / JS）を使う場合

Docker 環境では `php artisan dev` の代わりに、ホストのターミナルから **`node` コンテナ** を起動します。

```bash
# Vite 開発サーバーを起動（node_modules が未インストールなら自動で npm install も実行）
docker compose up -d node

# 停止
docker compose stop node

# デザインが反映されないときの再起動
docker compose restart node
```

---

## 4. （参考）プロジェクトを新規作成する手順

`backend-laravel/` が空の状態から作り直す場合は、`app` コンテナ内（`/var/www/html`）で以下を実行します。

```bash
composer create-project laravel/laravel .
npm install
```

---

## トラブルシューティング

| 症状 | 確認・対処 |
| :--- | :--- |
| `Unable to locate file in Vite manifest` | ホスト側で `docker compose up -d node` を実行 |
| デザインが崩れている / CSS が反映されない | ホスト側で `docker compose restart node` を実行 |
| `php: command not found` | `docker compose exec app bash` で `app` コンテナに入っているか確認（プロンプトが `dev@...` か） |
| ポート `8000` が使用中 | 古いコンテナやローカルの `php artisan serve` が起動していないか確認し、`docker compose down` で停止 |
