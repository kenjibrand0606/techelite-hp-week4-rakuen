<?php
// ==============================
// パンくず（今いる場所を「トップ ＞ 運営会社」のように見せる部品）
//
// 使い方：header.php のあとで、$breadcrumbs を決めてから読み込む
//   $breadcrumbs = [
//       ['label' => 'トップ',   'url' => 'index.php'],
//       ['label' => '運営会社', 'url' => ''], // 最後（今のページ）は url を空にする
//   ];
//   include __DIR__ . '/includes/breadcrumb.php';
//
// ※ 途中の項目も、url を空にすると、リンクにしないで文字だけを出す（例：送信のあとの「予約内容の確認」）
// ※ 区切りの「＞」は css/style.css で付ける
// ==============================

// $breadcrumbs が決まっていないページ（TOP など）では、何も出さない
if (!empty($breadcrumbs)) :

    // 最後の項目の番号（0 から数えるので、個数から 1 を引く）
    $last_index = count($breadcrumbs) - 1;
?>
<nav class="breadcrumb" aria-label="パンくず">
  <ol class="breadcrumb__list">
    <?php foreach ($breadcrumbs as $index => $breadcrumb) : ?>
      <li class="breadcrumb__item">
        <?php if ($index === $last_index) : // 最後（今のページ）はリンクにしない ?>
          <span class="breadcrumb__current" aria-current="page"><?php echo h($breadcrumb['label']); ?></span>
        <?php elseif ($breadcrumb['url'] === '') : // 途中の項目で url が空なら、文字だけを出す ?>
          <span class="breadcrumb__text"><?php echo h($breadcrumb['label']); ?></span>
        <?php else : ?>
          <a class="breadcrumb__link" href="<?php echo h($breadcrumb['url']); ?>"><?php echo h($breadcrumb['label']); ?></a>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
<?php endif; ?>
