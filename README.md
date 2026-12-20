# ダミー歯科クリニック（Week 3：PHP 共通化）

Week 2 のシンプル版を、PHP の `include` でヘッダー・フッターを共通化し、複数ページの形に作り変えました。

## ファイル構成

```
.
├── index.php            ← TOP（診療内容・よくある質問）
├── about.php            ← クリニック概要
├── contact.php          ← お問い合わせ（入力画面）
├── confirm.php          ← 入力内容の確認画面
├── includes/
│   ├── header.php       ← 共通ヘッダー（<!DOCTYPE html> 〜 <main>）
│   ├── footer.php       ← 共通フッター（</main> 〜 </html>）
│   └── functions.php    ← 共通の関数（h()：htmlspecialchars を短く書くためのもの）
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

## お問い合わせフォームの流れ

1. `contact.php` で入力する（JS で、空欄やメールの形をその場でチェック）
2. 「確認画面へ」を押すと、`confirm.php` に POST で送られる
3. `confirm.php` で `$_POST` を受け取る
4. 表示するときは、必ず `h()`（htmlspecialchars）を通す（XSS 対策）
5. 実際の送信は Week 8 で作る
