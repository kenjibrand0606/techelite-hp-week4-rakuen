<?php
// ==============================
// お知らせ一覧のページ
// ・ページを送る：news.php?page=2
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = 'お知らせ';
$page_description = '楽園雅苑からのお知らせの一覧です。'; // （仮）

// ページ送りの関数（get_page_number()）を、header.php より先に使うので、ここで読み込む
require_once __DIR__ . '/includes/functions.php';

// お知らせのデータ（$news_list。新しい順に並んでいる）を読み込む
require_once __DIR__ . '/includes/news-data.php';

// 1ページに出すお知らせの数
$news_per_page = 10;

// ページの数：お知らせの数 ÷ 10 を、切り上げる（12件なら2ページ）
$total_pages = (int) ceil(count($news_list) / $news_per_page);
$total_pages = max(1, $total_pages); // お知らせが0件でも、1ページとして数える

// URL の ?page= を確かめて、今のページの番号を決める（0 や abc なら 1、99 なら最後のページになる）
$current_page_number = get_page_number($total_pages);

// このページに出すお知らせだけを取り出す（2ページ目なら、11件目から10件）
$start        = ($current_page_number - 1) * $news_per_page;
$visible_news = array_slice($news_list, $start, $news_per_page);

include __DIR__ . '/includes/header.php';

// パンくず：トップ ＞ お知らせ
$breadcrumbs = [
    ['label' => 'トップ',   'url' => 'index.php'],
    ['label' => 'お知らせ', 'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<div class="news-page">

  <!-- ページの見出し（共通の部品） -->
  <h1 class="page-title">お知らせ</h1>

  <!-- お知らせの一覧（1件分の部品は includes/parts/news-item.php。TOP と同じもの） -->
  <ul class="news-list">
    <?php
    foreach ($visible_news as $news) {
        include __DIR__ . '/includes/parts/news-item.php';
    }
    ?>
  </ul>

  <!-- ページ送り（部品は includes/parts/pagination.php。ページが2つ以上あるときだけ出る） -->
  <?php
  $pagination_file   = 'news.php';
  $pagination_params = []; // カテゴリーがないので、残したい値はない
  include __DIR__ . '/includes/parts/pagination.php';
  ?>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
