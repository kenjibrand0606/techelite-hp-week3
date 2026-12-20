<?php $page_title = "ダミー歯科クリニック｜こわくない、通いたくなる歯医者さん"; ?>
<?php include 'includes/header.php'; ?>

    <!-- ===== ヒーロー（一番上の大きな見出し） ===== -->
    <section class="hero">
      <h1 class="hero__title">こわくない、<br>通いたくなる歯医者さん。</h1>
      <p class="hero__text">痛みの少ない治療と、ていねいな説明を大切にしています。</p>
      <a class="hero__button" href="contact.php">ご予約・お問い合わせ</a>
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

<?php include 'includes/footer.php'; ?>
