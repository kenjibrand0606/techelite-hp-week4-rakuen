// ==============================
// ハンバーガーメニューの開け閉め
// ・見た目は css/style.css の .is-open と .is-menu-open で変える
// ・ここでは、その class を付けたり外したりする
// ==============================

// 使う部品を HTML から探す
const header = document.querySelector('.header');
const hamburger = document.querySelector('.hamburger');
const menu = document.querySelector('.header__menu');
const main = document.querySelector('.main');
const footer = document.querySelector('.footer');

// メニューを横並びにする幅（css/style.css の @media の数字と必ずそろえる）
const pcSize = window.matchMedia('(min-width: 1360px)');

// メニューを開く・閉じる（isOpen が true なら開く、false なら閉じる）
function setMenu(isOpen) {
  // 見た目を切り替える
  header.classList.toggle('is-open', isOpen);

  // 開いている間は、うしろのページをスクロールできなくする
  document.body.classList.toggle('is-menu-open', isOpen);

  // 開いている間は、うしろのページを Tab キーでも選べなくする
  main.inert = isOpen;
  footer.inert = isOpen;

  // 読み上げソフトに、今の状態とボタンの役目を伝える
  hamburger.setAttribute('aria-expanded', String(isOpen));
  hamburger.setAttribute('aria-label', isOpen ? 'メニューを閉じる' : 'メニューを開く');
}

// ボタンを押したとき：開いていれば閉じ、閉じていれば開く
hamburger.addEventListener('click', () => {
  const isOpen = header.classList.contains('is-open');
  setMenu(!isOpen);
});

// メニューの中のリンクを押したとき：閉じる
// （「お部屋」など、同じページの中へ移動するリンクでは、閉じないとメニューが残るため）
menu.addEventListener('click', (event) => {
  if (event.target.closest('a')) {
    setMenu(false);
  }
});

// Esc キーを押したとき：開いていれば閉じて、ボタンに戻る
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && header.classList.contains('is-open')) {
    setMenu(false);
    hamburger.focus();
  }
});

// 開いたまま 1360px 以上に広げたとき：閉じる
pcSize.addEventListener('change', (event) => {
  if (event.matches) {
    setMenu(false);
  }
});
