<?php $page_title = "お問い合わせ｜ダミー歯科クリニック"; ?>
<?php include 'includes/header.php'; ?>

    <!-- ===== お問い合わせ ===== -->
    <section class="contact">
      <h1 class="section-title">お問い合わせ</h1>
      <p class="contact__text">お電話（03-0000-0000）またはフォームからお気軽にどうぞ。</p>

      <!-- action：送り先のファイル／method="post"：URL に出さずに送る -->
      <!-- novalidate：ブラウザの自動チェックを止めて、自分の JS でチェックする -->
      <form class="form" id="contact-form" action="confirm.php" method="post" novalidate>
        <div class="form__item">
          <label class="form__label" for="name">お名前</label>
          <input class="form__input" type="text" id="name" name="name">
          <p class="form__error" id="name-error"></p>
        </div>
        <div class="form__item">
          <label class="form__label" for="email">メールアドレス</label>
          <input class="form__input" type="email" id="email" name="email">
          <p class="form__error" id="email-error"></p>
        </div>
        <div class="form__item">
          <label class="form__label" for="message">お問い合わせ内容</label>
          <textarea class="form__input" id="message" name="message" rows="5"></textarea>
          <p class="form__error" id="message-error"></p>
        </div>
        <button class="form__button" type="submit">確認画面へ</button>
      </form>
    </section>

<?php include 'includes/footer.php'; ?>
