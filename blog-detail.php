<?php
// ==============================
// ブログ詳細のページ
// ・記事を開く：blog-detail.php?id=1
// ・ない番号のときは、「記事が見つかりません」と出す
// ==============================

// ブログの記事のデータ（$posts と $popular_post_ids）を読み込む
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

    // ---- 3. 人気記事を選ぶ（10件） ----

    // id から記事をすぐに取り出せる形にする（例：$posts_by_id[3] は、id が 3 の記事）
    $posts_by_id = array_column($posts, null, 'id');

    // 番号の一覧の順に、記事を入れていく
    $popular_posts = [];
    foreach ($popular_post_ids as $popular_id) {
        // 今開いている記事と、一覧にはあるのに記事がない番号は、飛ばす
        if ($popular_id !== $post_id && isset($posts_by_id[$popular_id])) {
            $popular_posts[] = $posts_by_id[$popular_id];
        }
    }
    $popular_posts = array_slice($popular_posts, 0, 10); // 先頭から10件だけにする

    // ---- 4. こんな記事も読まれています、に出す記事を選ぶ（2件） ----

    // 今開いている記事のほかを、同じカテゴリーと、ちがうカテゴリーに分ける
    // （$posts は新しい順なので、分けたあとも新しい順になる）
    $same_category_posts  = [];
    $other_category_posts = [];
    foreach ($posts as $post) {
        if ($post['id'] === $post_id) {
            continue; // 今開いている記事は飛ばす
        }
        if ($post['category'] === $current_post['category']) {
            $same_category_posts[] = $post;
        } else {
            $other_category_posts[] = $post;
        }
    }

    // 同じカテゴリーのうしろに、ほかの記事をつなげて、先頭から2件だけにする
    // （同じカテゴリーが2件に足りないときは、ほかの新しい記事が入る）
    $related_posts = array_slice(array_merge($same_category_posts, $other_category_posts), 0, 2);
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

    <!-- 記事の箱 -->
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

    <!-- 人気記事（PC では右の列、スマホでは記事の箱の下に出る） -->
    <?php if ($popular_posts) : ?>
      <aside class="popular-posts" aria-labelledby="popular-posts-title">
        <h2 class="popular-posts__title" id="popular-posts-title">人気記事</h2>
        <ol class="popular-posts__list">
          <?php foreach ($popular_posts as $post) : ?>
            <li class="popular-posts__item">
              <a class="popular-posts__link" href="<?php echo h($post['url']); ?>">
                <!-- 写真は飾りなので alt は空にする（となりにタイトルがあるため） -->
                <img class="popular-posts__image" src="<?php echo h($post['image']); ?>" alt="" width="52" height="34" loading="lazy">
                <span class="popular-posts__text"><?php echo h($post['title']); ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ol>
      </aside>
    <?php endif; ?>

    <!-- こんな記事も読まれています（カードの部品は includes/parts/post-card.php） -->
    <?php if ($related_posts) : ?>
      <section class="related-posts" aria-labelledby="related-posts-title">
        <h2 class="related-posts__title" id="related-posts-title">こんな記事も読まれています</h2>
        <div class="related-posts__cards">
          <?php
          foreach ($related_posts as $post) {
              include __DIR__ . '/includes/parts/post-card.php';
          }
          ?>
        </div>
      </section>
    <?php endif; ?>

  </div>

<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
