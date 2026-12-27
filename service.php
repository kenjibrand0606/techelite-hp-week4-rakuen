<?php
// ==============================
// サービスページ（動作確認用）
// メニューの「楽園雅苑のサービス」に下線（is-current）が付くかを見る
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = 'サービス';
$page_description = '楽園雅苑のサービスのご案内です。'; // （仮）

include __DIR__ . '/includes/header.php';

// パンくず：TOP ＞ サービス
$breadcrumbs = [
    ['label' => 'TOP',      'url' => 'index.php'],
    ['label' => 'サービス', 'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<!-- （仮）中身はあとで作る -->
<div class="sample-content">
  <h1>サービス</h1>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
