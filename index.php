<?php
// ==============================
// TOP ページ
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = ''; // TOP は空にする（タイトルは「楽園雅苑」だけになる）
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

<!-- 楽園雅苑の紹介 -->
<section class="intro">
  <div class="intro__inner">

    <!-- 見出し（金色の「楽園雅苑」の画像）と説明文 -->
    <div class="intro__body">
      <h2 class="intro__title">
        <img class="intro__title-image" src="images/logo-gold.png" alt="楽園雅苑" width="260" height="102">
      </h2>
      <p class="intro__text">自然美に囲まれた楽園で、<br>贅沢な癒しのひとときを<br>お過ごしください。</p>
    </div>

    <!-- 写真2枚（あとに書いた小さな写真が、手前に重なる） -->
    <!-- loading="lazy"：画面に近づいてから読み込む -->
    <div class="intro__photos">
      <img class="intro__photo intro__photo--large" src="images/about-1.jpg" alt="庭の紅葉が床に映りこむ和室" width="610" height="460" loading="lazy">
      <img class="intro__photo intro__photo--small" src="images/about-2.jpg" alt="お造りや椀物が並ぶ和食の膳" width="250" height="250" loading="lazy">
    </div>

  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
