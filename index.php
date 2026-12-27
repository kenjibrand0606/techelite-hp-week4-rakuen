<?php
// ==============================
// TOP ページ
// ==============================

// ページのタイトルと説明文（header.php で使う）
// TOP はタイトルを空にして、サイト名「楽園雅苑」だけを出す
$page_title       = '';
$page_description = '大分の自然環境と共に、身も心も癒やされる至福のひとときを提供します。';

include __DIR__ . '/includes/header.php';
?>

<!-- ヒーロー（メインの写真とキャッチコピー） -->
<section class="hero">

  <!-- 写真（最初に見える大事な写真なので、fetchpriority で先に読み込む） -->
  <img class="hero__image" src="images/top-hero.jpg" alt="鯉が泳ぐ池のある日本庭園と、明かりのともる宿の建物" width="1440" height="900" fetchpriority="high">

  <!-- 文字（hero__br-sp は、スマホだけの改行） -->
  <div class="hero__body">
    <h1 class="hero__title">大自然と調和する、<br class="hero__br-sp">極上の癒し。</h1>
    <p class="hero__text">大分の自然環境と共に、<br>身も心も癒やされる<br class="hero__br-sp">至福のひとときを提供します。</p>
  </div>

  <!-- 縦書きの SCROLL（PC だけに表示。飾りなので、読み上げソフトには読ませない） -->
  <p class="hero__scroll" aria-hidden="true">SCROLL</p>

</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
