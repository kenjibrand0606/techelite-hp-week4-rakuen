<?php
// ==============================
// お知らせ1件分の部品（TOP とお知らせ一覧で使う）
//
// 使い方：$news にお知らせ1件のデータを入れてから読み込む。<ul class="news-list"> の中で使う
//   <ul class="news-list">
//     foreach ($news_list as $news) {
//         include __DIR__ . '/includes/parts/news-item.php';
//     }
//   </ul>
//
// ※ $news_list は includes/news-data.php にある
// ※ h() を使うので、必ず header.php のあとに読み込む
// ※ 何回も読み込む部品なので、include_once ではなく include を使う
// ==============================

// 画面に出す日付：2023-10-20 の「-」を「/」に変えて、2023/10/20 にする
$news_date = str_replace('-', '/', $news['date']);
?>
<li class="news-item">
  <!-- 行全体をリンクにする。右の丸い「＞」は飾りなので、css/style.css で付ける -->
  <a class="news-item__link" href="<?php echo h($news['url']); ?>">
    <div class="news-item__body">
      <time class="news-item__date" datetime="<?php echo h($news['date']); ?>"><?php echo h($news_date); ?></time>
      <p class="news-item__title"><?php echo h($news['title']); ?></p>
    </div>
  </a>
</li>
