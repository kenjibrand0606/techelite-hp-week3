<?php
// 共通の関数（h()）を読み込む
require_once 'includes/functions.php';

// ① フォームから送られた値を受け取る
//    ?? '' ：送られてこなかったときは、空っぽにする（エラー防止）
$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

// ② 共通ヘッダーを読み込む
$page_title = "入力内容の確認｜ダミー歯科クリニック";
include 'includes/header.php';
?>

    <!-- ===== 入力内容の確認 ===== -->
    <section class="confirm">
      <h1 class="section-title">入力内容の確認</h1>

      <!-- 入力内容を表示する（必ず h() を通す） -->
      <table class="confirm__table">
        <tr>
          <th class="confirm__label">お名前</th>
          <td class="confirm__value"><?= h($name) ?></td>
        </tr>
        <tr>
          <th class="confirm__label">メールアドレス</th>
          <td class="confirm__value"><?= h($email) ?></td>
        </tr>
        <tr>
          <th class="confirm__label">お問い合わせ内容</th>
          <td class="confirm__value"><?= nl2br(h($message)) ?></td>
        </tr>
      </table>
      <p class="confirm__note">※ 実際の送信は Week 8 で作ります。</p>
      <p class="confirm__actions">
        <!-- history.back()：ブラウザの「戻る」と同じ。入力した内容が残ったまま戻れる -->
        <button class="confirm__back" type="button" onclick="history.back()">修正する</button>
      </p>
    </section>

<?php include 'includes/footer.php'; ?>
