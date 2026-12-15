# お問い合わせフォーム

## 目次

- [概要](#概要)
- [使用技術](#使用技術)
- [開発環境 URL](#開発環境-url)
- [環境構築手順](#環境構築手順)
- [動作確認方法](#動作確認方法)
- [ER 図](#er-図)
- [API エンドポイント一覧](#api-エンドポイント一覧)
- [テスト](#テスト)
- [初期構築時の手順（参考）](#初期構築時の手順参考)
- [作成者](#作成者)

## 概要

お問い合わせの入力・確認・送信ができる Web アプリです。管理者は管理画面で、お問い合わせの検索・詳細表示・削除・CSV 出力と、タグの管理ができます。外部システム向けに、お問い合わせの公開 REST API も提供しています。

### 主な機能

- お問い合わせフォーム（入力 → 確認 → 送信 → サンクスページ）
- 管理画面（ログイン必須）
  - お問い合わせ一覧の検索（キーワード・性別・カテゴリ・日付）とページネーション（7件ごと）
  - お問い合わせの詳細表示・削除
  - 検索条件に応じた CSV エクスポート
  - タグの作成・更新・削除
- 公開 API（認証不要）：お問い合わせの一覧・詳細・作成・更新・削除

## 使用技術

- PHP 8.5.12
- Laravel 10.50.4
- MySQL 8.4
- Docker（Laravel Sail）。Web サーバーは Sail 標準のもので、Nginx は使用していません
- phpMyAdmin
- Laravel Fortify（認証）
- Vite / Tailwind CSS
- PHPUnit（テスト）、Laravel Pint（コード整形）

## 開発環境 URL

- アプリケーション：http://localhost
- 管理画面：http://localhost/admin
- phpMyAdmin：http://localhost:8080

## 環境構築手順

前提：Docker と Docker Compose が使えること（Windows の場合は WSL2 上で実行）。

1. リポジトリをクローンします。

   ```bash
   git clone https://github.com/NorihiroKaneko/contact-form-app.git
   cd contact-form-app
   ```

2. `.env` を作成します。

   ```bash
   cp .env.example .env
   ```

   DB 接続情報が、次の内容になっていることを確認します。

   ```
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=sail
   DB_PASSWORD=password
   ```

3. Composer の依存パッケージをインストールします。

   ```bash
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
       laravelsail/php82-composer:latest \
       composer install --ignore-platform-reqs
   ```

4. コンテナを起動します。

   ```bash
   ./vendor/bin/sail up -d
   ```

   以降は `sail` コマンドを使います。エイリアスの設定例です。

   ```bash
   echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.bashrc
   exec $SHELL
   ```

5. フロントエンドの依存パッケージをインストールします。

   ```bash
   sail npm install
   ```

6. アプリケーションキーを生成します。

   ```bash
   sail artisan key:generate
   ```

7. テーブルを作成し、初期データを投入します。

   ```bash
   sail artisan migrate --seed
   ```

8. 画面を表示する場合は、Vite を起動します。画面の表示（CSS）に必要で、実行したままにしておく必要があります。

   ```bash
   sail npm run dev
   ```

日本語化は、`FormRequest` の `messages()` と `lang/ja` で行っています。`laravel-lang/*` 系のパッケージは使用していません。

## 動作確認方法

### 管理画面のログイン情報

- メールアドレス：`test@example.com`
- パスワード：`password`

### 画面一覧

| パス | 画面 | ログイン |
|---|---|---|
| `/` | お問い合わせ入力 | 不要 |
| `/contacts/confirm` | お問い合わせ確認 | 不要 |
| `/thanks` | サンクス | 不要 |
| `/login` | ログイン | 不要 |
| `/admin` | 管理画面（一覧・検索・タグ管理） | 必要 |
| `/admin/contacts/{id}` | お問い合わせ詳細 | 必要 |
| `/admin/tags/{id}/edit` | タグ編集 | 必要 |
| `/contacts/export` | CSV ダウンロード（検索条件を引き継ぎ） | 必要 |

## ER 図

![ER図](docs/er-diagram.png)

## API エンドポイント一覧

認証は不要です。バリデーションエラーは 422、存在しない ID は 404 を返します（`Accept: application/json` を指定してください）。

| メソッド | パス | 概要 |
|---|---|---|
| GET | `/api/v1/contacts` | お問い合わせ一覧（`keyword`、`gender`、`category_id`、`date`、`page`、`per_page` で絞り込み・ページ指定） |
| GET | `/api/v1/contacts/{contact}` | お問い合わせ詳細 |
| POST | `/api/v1/contacts` | お問い合わせ作成（`tag_ids` でタグを紐づけ） |
| PUT | `/api/v1/contacts/{contact}` | お問い合わせ更新 |
| DELETE | `/api/v1/contacts/{contact}` | お問い合わせ削除（204 を返す） |

### 呼び出し例

一覧（1ページ2件）：

```bash
curl -s -H "Accept: application/json" "http://localhost/api/v1/contacts?per_page=2"
```

作成：

```bash
curl -s -X POST -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"first_name":"山田","last_name":"太郎","gender":1,"email":"yamada@example.com","tel":"09012345678","address":"東京都渋谷区","category_id":1,"detail":"配送日について","tag_ids":[1,2]}' \
  http://localhost/api/v1/contacts
```

## テスト

### テストの実行

```bash
sail artisan test
```

コード整形の確認：

```bash
sail bin pint --test
```

### 要件・テストファイル対応表

要件シート「テスト要件」の各項目が、どのテストファイルで確認されているかを示します。
バリデーションとモデルのリレーションは Unit テスト（`tests/Unit`）、画面表示・認証・API の動作は Feature テスト（`tests/Feature`）で確認しています。

- テストは全部で 72 件で、すべて通過します（`sail artisan test`）。
- コードカバレッジは 78.1%です（`sail artisan test --coverage`、Xdebug が必要です）。
- 「応用」の CSV 出力と API も、同じ表に含めています。

| 要件 | 種別 | テストファイル |
|---|---|---|
| 問い合わせ一覧検索のバリデーション | Unit | `tests/Unit/IndexContactRequestTest.php` |
| 問い合わせ保存のバリデーション | Unit | `tests/Unit/StoreContactRequestTest.php` |
| タグ新規登録のバリデーション | Unit | `tests/Unit/StoreTagRequestTest.php` |
| タグ更新のバリデーション | Unit | `tests/Unit/UpdateTagRequestTest.php` |
| カテゴリ・お問い合わせ・タグのリレーション | Unit | `tests/Unit/ModelRelationTest.php` |
| ページ表示・管理画面のアクセス制御 | Feature | `tests/Feature/PageAccessTest.php` |
| フォーム確認ページ表示・お問い合わせ送信 | Feature | `tests/Feature/ContactFormTest.php` |
| 検索・ページネーション・詳細・削除 | Feature | `tests/Feature/AdminContactTest.php` |
| タグ CRUD・認証 | Feature | `tests/Feature/AdminTagTest.php` |
| CSV 出力のバリデーション | Unit | `tests/Unit/ExportContactRequestTest.php` |
| CSV 出力 | Feature | `tests/Feature/ExportCsvTest.php` |
| API 検索のバリデーション | Unit | `tests/Unit/Api/IndexContactRequestTest.php` |
| API 作成のバリデーション | Unit | `tests/Unit/Api/StoreContactRequestTest.php` |
| API 一覧 | Feature | `tests/Feature/Api/ContactIndexTest.php` |
| API 詳細 | Feature | `tests/Feature/Api/ContactShowTest.php` |
| API 作成 | Feature | `tests/Feature/Api/ContactStoreTest.php` |
| API 更新 | Feature | `tests/Feature/Api/ContactUpdateTest.php` |
| API 削除 | Feature | `tests/Feature/Api/ContactDestroyTest.php` |

## 初期構築時の手順（参考）

このリポジトリは、COACHTECH 指定の次の手順で構築済みです。新規にプロジェクトを作る場合の参考です。

<details>
<summary>手順 1〜8 を表示</summary>

### 1. Laravel プロジェクトの作成（Laravel 10.x）

`curl -s "https://laravel.build/..."` は最新版の Laravel が入るため、使用しません。

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    composer create-project laravel/laravel:^10.0 contact-form-app
```

### 2. Laravel Sail のインストール

```bash
cd contact-form-app

docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    composer require laravel/sail --dev

docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    php artisan sail:install --with=mysql
```

### 3. `.env` の設定

DB 接続情報が、次の内容と一致していることを確認します。`DB_HOST` は `localhost` ではなく、コンテナ名の `mysql` を指定します。

```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 4. phpMyAdmin の追加

`compose.yaml` の `mysql` サービスの後に、次を追加します。

```yaml
    phpmyadmin:
        image: 'phpmyadmin:latest'
        ports:
            - '${FORWARD_PHPMYADMIN_PORT:-8080}:80'
        environment:
            PMA_HOST: mysql
            PMA_USER: '${DB_USERNAME}'
            PMA_PASSWORD: '${DB_PASSWORD}'
        networks:
            - sail
        depends_on:
            - mysql
```

### 5. Sail の起動とエイリアス設定

```bash
./vendor/bin/sail up -d

echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.bashrc
exec $SHELL
```

zsh の場合は、`~/.bashrc` を `~/.zshrc` に読み替えます。

Apple Silicon（M1/M2/M3）の Mac で `sail up -d` 時に `no matching manifest for linux/arm64/v8` が出る場合は、`compose.yaml` の `mysql` サービスに `platform: 'linux/amd64'` を追加します。

```yaml
mysql:
    image: 'mysql/mysql-server:8.0'
    platform: 'linux/amd64'
    ports:
```

### 6. フロントエンドのセットアップ（Vite & Tailwind CSS）

`sail npm install` は、コンテナが起動している状態（手順5のあと）で実行します。

```bash
sail npm install
sail npm install -D tailwindcss@^3.4.0 postcss autoprefixer
sail npm install alpinejs
sail npx tailwindcss init -p
```

`tailwind.config.js` を、次のように設定します。

```js
/** @type {import("tailwindcss").Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
```

提供リポジトリの `resources` ディレクトリと入れ替えます。

```bash
git clone https://github.com/coachtech-prepared-file/Preparedblade-ConfirmationTest-ContactForm.git
```

プロジェクトの `resources` フォルダを削除し、クローンしたリポジトリ内の `resources` フォルダを、プロジェクト直下にコピーします。

Vite の開発サーバーを起動します。

```bash
sail npm run dev
```

### 7. アプリケーションキーの生成

```bash
sail artisan key:generate
```

### 8. マイグレーションと初期データの投入

```bash
sail artisan migrate --seed
```

データベースをリセットする場合は、次を実行します。

```bash
sail artisan migrate:fresh --seed
```

</details>

## 作成者

金子 典弘