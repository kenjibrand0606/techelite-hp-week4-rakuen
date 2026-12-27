<?php
// ==============================
// 全ページ共通のフッター（</main> から </html> まで）
//
// 使い方：各ページの最後で読み込む
//   include __DIR__ . '/includes/footer.php';
//
// ※ $global_nav と h() を使うので、必ず header.php のあとに読み込む
// ==============================

// 上の段：ヘッダーと同じ5項目（$global_nav）に、2項目を足す
$footer_nav = array_merge($global_nav, [
    ['label' => 'ブログ',   'url' => 'blog.php'],
    ['label' => 'お知らせ', 'url' => 'news.php'],
]);

// 下の段：url が空の項目は、リンクなしの文字だけにする
$footer_sub_nav = [
    ['label' => '運営会社情報',         'url' => 'about.php'],
    ['label' => 'プライバシーポリシー', 'url' => 'privacy.php'],
    ['label' => '利用規約',             'url' => ''], // （仮）ページを作るか、メンターに確認中
];
?>
</main>

<footer class="footer">
  <div class="footer__inner">

    <!-- ロゴ（大きさはスクショから計算した値（仮）） -->
    <a class="footer__logo" href="index.php">
      <img class="footer__logo-image" src="images/logo-gold.png" alt="楽園雅苑" width="195" height="77">
    </a>

    <!-- 上の段 -->
    <nav class="footer-nav" aria-label="フッターメニュー">
      <ul class="footer-nav__list">
        <?php foreach ($footer_nav as $nav_item) : ?>
          <li class="footer-nav__item">
            <a class="footer-nav__link" href="<?php echo h($nav_item['url']); ?>"><?php echo h($nav_item['label']); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <!-- 下の段 -->
    <ul class="footer-sub-nav">
      <?php foreach ($footer_sub_nav as $nav_item) : ?>
        <li class="footer-sub-nav__item">
          <?php if ($nav_item['url'] !== '') : ?>
            <a class="footer-sub-nav__link" href="<?php echo h($nav_item['url']); ?>"><?php echo h($nav_item['label']); ?></a>
          <?php else : ?>
            <span class="footer-sub-nav__text"><?php echo h($nav_item['label']); ?></span>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>

    <!-- コピーライト -->
    <p class="footer__copyright"><small>&copy; RAKUENGAEN.</small></p>

  </div>
</footer>

<script src="js/main.js"></script>
</body>
</html>
