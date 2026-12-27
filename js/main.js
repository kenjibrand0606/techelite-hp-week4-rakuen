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


// ==============================
// お部屋のタブの切り替え（TOP）
// ・タブの色は css/style.css の aria-selected="true" で変わる
// ・タブがないページでは tabs が空になるので、何も起きない（エラーにもならない）
// ==============================

// お部屋のタブを全部探す
const tabs = document.querySelectorAll('.room__tab');

// 押されたタブを選び、そのカードだけを表示する
function selectTab(selectedTab) {
  tabs.forEach((tab) => {
    const isSelected = (tab === selectedTab);

    // タブと結びついているカードを探す（aria-controls に、カードの id が書いてある）
    const panel = document.getElementById(tab.getAttribute('aria-controls'));

    // 選んだタブに印を付け、ほかのタブの印は外す
    tab.setAttribute('aria-selected', String(isSelected));

    // Tab キーで止まるのは、選んだタブだけにする
    tab.tabIndex = isSelected ? 0 : -1;

    // 選んだタブのカードを表示し、ほかのカードは隠す
    panel.hidden = !isSelected;
  });
}

tabs.forEach((tab, index) => {
  // タブを押したとき：そのタブに切り替える
  tab.addEventListener('click', () => {
    selectTab(tab);
  });

  // 左右の矢印キーを押したとき：となりのタブに切り替える
  tab.addEventListener('keydown', (event) => {
    let nextIndex;

    if (event.key === 'ArrowRight') {
      nextIndex = (index + 1) % tabs.length; // 最後のタブの次は、最初に戻る
    } else if (event.key === 'ArrowLeft') {
      nextIndex = (index - 1 + tabs.length) % tabs.length; // 最初のタブの前は、最後に行く
    } else {
      return; // ほかのキーでは何もしない
    }

    event.preventDefault(); // 矢印キーで画面が横に動くのを止める
    selectTab(tabs[nextIndex]);
    tabs[nextIndex].focus();
  });
});
