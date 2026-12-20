# ダミー歯科クリニック（Week 3：PHP 共通化）

Week 2 のシンプル版を、PHP の `include` でヘッダー・フッターを共通化した形に作り変えています。

## ファイル構成

```
.
├── index.php            ← TOP ページ
├── includes/
│   ├── header.php       ← 共通ヘッダー（<!DOCTYPE html> 〜 <main>）
│   └── footer.php       ← 共通フッター（</main> 〜 </html>）
├── css/
│   └── style.css
├── js/
│   └── main.js
├── img/
│   └── favicon.svg
├── .gitignore
└── README.md
```

## 動かし方

このフォルダでターミナルを開き、次のコマンドでサーバーを起動します。

```
php -S localhost:8000
```

ブラウザで `http://localhost:8000/index.php` を開きます（止めるときは `Ctrl + C`）。

## 共通化のしくみ

各ページは、次の順番で書きます。

```php
<?php $page_title = "ページのタイトル"; ?>   // ① タイトルを決める
<?php include 'includes/header.php'; ?>    // ② 共通ヘッダーを読み込む

ページだけの中身

<?php include 'includes/footer.php'; ?>    // ③ 共通フッターを読み込む
```

ヘッダーやフッターを直すときは、`includes/` の中のファイルを1か所直すだけで、全ページに反映されます。
WordPress の `get_header()` / `get_footer()` と同じ考え方です。
