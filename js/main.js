// ==============================
// 1. ハンバーガーメニュー
// ==============================
const menuButton = document.querySelector(".header__menu-button");
const nav = document.querySelector(".header__nav");
const navLinks = document.querySelectorAll(".header__link");

// ボタンを押したら、メニューを開く／閉じる
menuButton.addEventListener("click", () => {
  nav.classList.toggle("is-open");
});

// メニューの項目を押したら、メニューを閉じる
navLinks.forEach((link) => {
  link.addEventListener("click", () => {
    nav.classList.remove("is-open");
  });
});

// ==============================
// 2. よくある質問（アコーディオン）
// ==============================
const questions = document.querySelectorAll(".faq__question");

// 質問を押したら、その質問の箱（.faq__item）を開く／閉じる
questions.forEach((question) => {
  question.addEventListener("click", () => {
    question.parentElement.classList.toggle("is-open");
  });
});

// ==============================
// 3. トップへ戻るボタン
// ==============================
const backToTop = document.querySelector(".back-to-top");

// スクロールしたら、300px より下ならボタンを表示する
window.addEventListener("scroll", () => {
  if (window.scrollY > 300) {
    backToTop.classList.add("is-visible");
  } else {
    backToTop.classList.remove("is-visible");
  }
});

// ボタンを押したら、ページの一番上へなめらかに戻る
backToTop.addEventListener("click", () => {
  window.scrollTo({ top: 0, behavior: "smooth" });
});

// ==============================
// 4. お問い合わせフォームの入力チェック
// ==============================
const form = document.querySelector("#contact-form");
const nameInput = document.querySelector("#name");
const emailInput = document.querySelector("#email");
const messageInput = document.querySelector("#message");
const result = document.querySelector("#form-result");

// エラーを表示する（赤枠＋下に赤字）
function showError(input, text) {
  input.classList.add("is-error");
  document.getElementById(input.id + "-error").textContent = text;
}

// エラーを消す
function clearError(input) {
  input.classList.remove("is-error");
  document.getElementById(input.id + "-error").textContent = "";
}

// 送信ボタンを押したとき
form.addEventListener("submit", (event) => {
  event.preventDefault(); // ページの再読み込みを止める

  let isOk = true; // 全部 OK かどうかの目印
  result.textContent = "";

  // お名前：空、または空白だけなら NG（trim で前後の空白を取る）
  if (nameInput.value.trim() === "") {
    showError(nameInput, "お名前を入力してください");
    isOk = false;
  } else {
    clearError(nameInput);
  }

  // メールアドレス：空なら NG、形式が違っても NG
  const email = emailInput.value.trim();
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // 「文字@文字.文字」の形
  if (email === "") {
    showError(emailInput, "メールアドレスを入力してください");
    isOk = false;
  } else if (!emailPattern.test(email)) {
    showError(emailInput, "メールアドレスの形式が正しくありません");
    isOk = false;
  } else {
    clearError(emailInput);
  }

  // お問い合わせ内容：空、または空白だけなら NG
  if (messageInput.value.trim() === "") {
    showError(messageInput, "お問い合わせ内容を入力してください");
    isOk = false;
  } else {
    clearError(messageInput);
  }

  // 全部 OK なら、メッセージを表示する
  if (isOk) {
    result.textContent = "送信内容に問題ありません（実際の送信は Week 8 で作ります）";
  }
});
