<?php
// ==============================
// 記事カード1枚分の部品（TOP とブログ一覧で使う）
//
// 使い方：$post に記事1件のデータを入れてから読み込む
//   foreach ($posts as $post) {
//       include __DIR__ . '/includes/parts/post-card.php';
//   }
//
// ※ $posts は includes/posts.php にある
// ※ h() を使うので、必ず header.php のあとに読み込む
// ※ 何回も読み込む部品なので、include_once ではなく include を使う
// ==============================

// 画面に出す日付：2023-10-15 の「-」を「/」に変えて、2023/10/15 にする
$post_date = str_replace('-', '/', $post['date']);
?>
<article class="post-card">
  <!-- カード全体を、記事のページへのリンクにする -->
  <a class="post-card__link" href="<?php echo h($post['url']); ?>">
    <img class="post-card__image" src="<?php echo h($post['image']); ?>" alt="<?php echo h($post['alt']); ?>" width="380" height="230" loading="lazy">
    <div class="post-card__body">
      <time class="post-card__date" datetime="<?php echo h($post['date']); ?>"><?php echo h($post_date); ?></time>
      <h3 class="post-card__title"><?php echo h($post['title']); ?></h3>
      <span class="post-card__category"><?php echo h($post['category']); ?></span>
    </div>
  </a>
</article>
