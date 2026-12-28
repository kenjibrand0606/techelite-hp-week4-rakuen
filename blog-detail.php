<?php
// ==============================
// ブログ詳細のページ
// ・記事を開く：blog-detail.php?id=1
// ・ない番号のときは、「記事が見つかりません」と出す
// ==============================

// ブログの記事のデータ（$posts）を読み込む
require_once __DIR__ . '/includes/posts.php';

// ---- 1. 記事を探す ----

// URL の ?id= の値を数字に変える。数字でないときは false になる
$post_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

// 同じ id の記事を探す。見つからなければ null のまま
$current_post = null;
foreach ($posts as $post) {
    if ($post['id'] === $post_id) {
        $current_post = $post;
        break; // 見つかったら、探すのをやめる
    }
}

// ---- 2. ページのタイトルと説明文を決める（header.php で使う） ----

if ($current_post === null) {
    // 「このページはありません」という番号（404）を、ブラウザや検索エンジンに伝える
    // ※ 画面に何かを出す前に送るので、header.php より先に書く
    http_response_code(404);

    $page_title       = '記事が見つかりません'; // （仮）
    $page_description = 'お探しの記事は見つかりませんでした。'; // （仮）
} else {
    $page_title       = $current_post['title'];
    $page_description = '楽園雅苑のブログ「' . $current_post['title'] . '」のページです。'; // （仮）
}

include __DIR__ . '/includes/header.php';

// パンくず：トップ ＞ ブログ一覧 ＞ 記事のタイトル（見つからないときは「記事が見つかりません」）
$breadcrumbs = [
    ['label' => 'トップ',     'url' => 'index.php'],
    ['label' => 'ブログ一覧', 'url' => 'blog.php'],
    ['label' => $page_title,  'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<?php if ($current_post === null) : ?>

  <!-- 記事が見つからないとき（Figma にない画面（仮）） -->
  <div class="post-not-found">
    <h1 class="page-title">記事が見つかりません</h1>
    <p class="post-not-found__text">お探しの記事は、見つかりませんでした。</p>
    <a class="link-button" href="blog.php">
      ブログ一覧はこちら
      <img class="link-button__arrow" src="images/arrow-gold.png" alt="" width="22" height="7">
    </a>
  </div>

<?php else : ?>

  <div class="post-detail">

    <!-- 記事の箱（次回、このうしろに人気記事を足す） -->
    <article class="post-detail__main">
      <h1 class="post-detail__title"><?php echo h($current_post['title']); ?></h1>

      <!-- 日付とカテゴリー（2023-10-15 の「-」を「/」に変えて出す） -->
      <div class="post-detail__meta">
        <time class="post-detail__date" datetime="<?php echo h($current_post['date']); ?>"><?php echo h(str_replace('-', '/', $current_post['date'])); ?></time>
        <span class="post-detail__category"><?php echo h($current_post['category']); ?></span>
      </div>

      <img class="post-detail__image" src="<?php echo h($current_post['image']); ?>" alt="<?php echo h($current_post['alt']); ?>" width="780" height="470">

      <!-- 記事の本文（今は、どの記事でも同じ見本を出す（仮）） -->
      <div class="post-body">
        <?php include __DIR__ . '/includes/parts/post-body-sample.php'; ?>
      </div>
    </article>

  </div>

<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
