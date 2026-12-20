<?php $page_title = "ダミー歯科クリニック｜こわくない、通いたくなる歯医者さん"; ?>
<?php include 'includes/header.php'; ?>

    <!-- ===== ヒーロー（一番上の大きな見出し） ===== -->
    <section class="hero">
      <h1 class="hero__title">こわくない、<br>通いたくなる歯医者さん。</h1>
      <p class="hero__text">痛みの少ない治療と、ていねいな説明を大切にしています。</p>
      <a class="hero__button" href="#contact">ご予約・お問い合わせ</a>
    </section>

    <!-- ===== 診療内容 ===== -->
    <section class="services" id="services">
      <h2 class="section-title">診療内容</h2>
      <div class="services__list">
        <div class="card">
          <img class="card__image" src="https://placehold.co/600x400?text=General" alt="歯科医師が診察している様子">
          <h3 class="card__title">一般歯科</h3>
          <p class="card__text">虫歯や歯周病の治療から定期検診まで。できるだけ削らない治療を心がけています。</p>
        </div>
        <div class="card">
          <img class="card__image" src="https://placehold.co/600x400?text=Pediatric" alt="歯みがきをする子ども">
          <h3 class="card__title">小児歯科</h3>
          <p class="card__text">お子さまのペースに合わせて、歯医者に慣れるところから始めます。</p>
        </div>
        <div class="card">
          <img class="card__image" src="https://placehold.co/600x400?text=Whitening" alt="白い歯で笑う女性">
          <h3 class="card__title">ホワイトニング</h3>
          <p class="card__text">歯を削らずに白くする施術です。院内とご自宅の2種類があります。</p>
        </div>
      </div>
    </section>

    <!-- ===== クリニック概要 ===== -->
    <section class="about" id="about">
      <h2 class="section-title">クリニック概要</h2>
      <table class="about__table">
        <tr>
          <th class="about__label">医院名</th>
          <td class="about__value">ダミー歯科クリニック</td>
        </tr>
        <tr>
          <th class="about__label">所在地</th>
          <td class="about__value">東京都ダミー区サンプル町1-2-3</td>
        </tr>
        <tr>
          <th class="about__label">診療時間</th>
          <td class="about__value">月〜金 9:30〜19:00／土 9:30〜17:00</td>
        </tr>
        <tr>
          <th class="about__label">休診日</th>
          <td class="about__value">日曜・祝日</td>
        </tr>
        <tr>
          <th class="about__label">電話番号</th>
          <td class="about__value">03-0000-0000</td>
        </tr>
      </table>
    </section>

    <!-- ===== よくある質問 ===== -->
    <section class="faq" id="faq">
      <h2 class="section-title">よくある質問</h2>
      <div class="faq__list">
        <div class="faq__item">
          <button class="faq__question" type="button">予約なしでも診てもらえますか？</button>
          <p class="faq__answer">はい、対応しています。ただし、予約の方が優先になるため、お待ちいただくことがあります。</p>
        </div>
        <div class="faq__item">
          <button class="faq__question" type="button">子どもが歯医者を怖がるのですが、大丈夫ですか？</button>
          <p class="faq__answer">はい。まずは診察台に座るなど、歯医者に慣れるところから始めます。</p>
        </div>
        <div class="faq__item">
          <button class="faq__question" type="button">駐車場はありますか？</button>
          <p class="faq__answer">専用の駐車場はありません。近くのコインパーキングをご利用ください。</p>
        </div>
      </div>
    </section>

    <!-- ===== お問い合わせ ===== -->
    <section class="contact" id="contact">
      <h2 class="section-title">お問い合わせ</h2>
      <p class="contact__text">お電話（03-0000-0000）またはフォームからお気軽にどうぞ。</p>

      <!-- novalidate：ブラウザの自動チェックを止めて、自分の JS でチェックする -->
      <form class="form" id="contact-form" novalidate>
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
        <button class="form__button" type="submit">送信する</button>
        <p class="form__result" id="form-result"></p>
      </form>
    </section>

<?php include 'includes/footer.php'; ?>
