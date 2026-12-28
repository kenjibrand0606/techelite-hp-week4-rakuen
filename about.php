<?php
// ==============================
// 運営会社情報のページ
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = '運営会社情報';
$page_description = '楽園雅苑の運営会社情報のご案内です。'; // （仮）

include __DIR__ . '/includes/header.php';

// パンくず：トップ ＞ 運営会社情報
$breadcrumbs = [
    ['label' => 'トップ',       'url' => 'index.php'],
    ['label' => '運営会社情報', 'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<div class="about">

  <!-- ページの見出し（共通の部品） -->
  <h1 class="page-title">運営会社情報</h1>

  <!-- 会社情報の表（共通の部品）。dt が項目名、dd が中身。1行ずつ div で包む -->
  <dl class="info-table">
    <div class="info-table__row">
      <dt class="info-table__name">会社名</dt>
      <dd class="info-table__body">桜庭観光株式会社</dd>
    </div>
    <!-- 所在地は、Figma のスマホ版にはないが、PC と同じく入れる（メンターに確認中） -->
    <div class="info-table__row">
      <dt class="info-table__name">所在地</dt>
      <dd class="info-table__body">〒879-5425 大分県由布市庄内町渕</dd>
    </div>
    <div class="info-table__row">
      <dt class="info-table__name">電話番号</dt>
      <dd class="info-table__body">0123-456-7890</dd>
    </div>
    <div class="info-table__row">
      <dt class="info-table__name">メールアドレス</dt>
      <dd class="info-table__body"><a class="info-table__link" href="mailto:info@sakuraba-ryokan.com">info@sakuraba-ryokan.com</a></dd>
    </div>
    <div class="info-table__row">
      <dt class="info-table__name">ウェブサイト</dt>
      <dd class="info-table__body"><a class="info-table__link" href="index.php">楽園雅苑ウェブサイト</a></dd>
    </div>
    <div class="info-table__row">
      <dt class="info-table__name">代表者名</dt>
      <dd class="info-table__body">山田太郎</dd>
    </div>
    <div class="info-table__row">
      <dt class="info-table__name">創立年</dt>
      <dd class="info-table__body">1998年</dd>
    </div>
    <div class="info-table__row">
      <dt class="info-table__name">事業内容</dt>
      <dd class="info-table__body">温泉宿「楽園雅苑」の運営</dd>
    </div>
    <div class="info-table__row">
      <dt class="info-table__name">会社概要</dt>
      <dd class="info-table__body">桜庭観光株式会社は、大分県内で美しい自然環境と伝統的な温泉文化を提供するリゾート施設を運営する会社です。私たちの温泉宿「楽園雅苑」では、四季折々の美しい景色と温泉を楽しむ贅沢な滞在を提供しております。</dd>
    </div>
  </dl>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
