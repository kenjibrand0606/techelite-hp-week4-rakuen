<?php
// ==============================
// 運営会社ページ（動作確認用）
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = '運営会社';
$page_description = '楽園雅苑の運営会社のご案内です。'; // （仮）

include __DIR__ . '/includes/header.php';

// パンくず：TOP ＞ 運営会社
$breadcrumbs = [
    ['label' => 'TOP',      'url' => 'index.php'],
    ['label' => '運営会社', 'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<!-- （仮）中身はあとで作る -->
<div class="sample-content">
  <h1>運営会社</h1>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
