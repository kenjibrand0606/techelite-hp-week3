<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- ページごとのタイトル（各ページで $page_title に入れた文字。無ければ医院名） -->
  <title><?= $page_title ?? "ダミー歯科クリニック" ?></title>
  <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ===== ヘッダー（全ページ共通） ===== -->
  <header class="header">
    <div class="header__inner">
      <a class="header__logo" href="#">ダミー歯科クリニック</a>

      <!-- ハンバーガーボタン（スマホだけ表示） -->
      <button class="header__menu-button" type="button" aria-label="メニュー">
        <span class="header__menu-line"></span>
        <span class="header__menu-line"></span>
        <span class="header__menu-line"></span>
      </button>

      <!-- メニュー -->
      <nav class="header__nav">
        <ul class="header__list">
          <li class="header__item"><a class="header__link" href="#services">診療内容</a></li>
          <li class="header__item"><a class="header__link" href="#about">クリニック概要</a></li>
          <li class="header__item"><a class="header__link" href="#faq">よくある質問</a></li>
          <li class="header__item"><a class="header__link" href="#contact">ご予約・お問い合わせ</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
