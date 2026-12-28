<?php
// ==============================
// ブログ一覧のページ
// ・カテゴリーで絞り込む：blog.php?category=観光地
// ・ページを送る        ：blog.php?page=2
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = 'ブログ一覧';
$page_description = '楽園雅苑のブログの一覧です。観光地や温泉の豆知識、料理についてご紹介します。'; // （仮）

// ブログの記事のデータ（$posts）を読み込む
require_once __DIR__ . '/includes/posts.php';

// 1ページに出す記事の数
$posts_per_page = 9;

// ---- 1. カテゴリーを調べる ----

// 記事にあるカテゴリーの一覧を作る（array_unique で、同じものを1つにまとめる）
$categories = array_unique(array_column($posts, 'category'));

// URL の ?category= の値を受け取る。一覧にあるものと同じでなければ、空（ALL）にする
$current_category = $_GET['category'] ?? '';
if (!in_array($current_category, $categories, true)) {
    $current_category = '';
}

// カテゴリーが選ばれていれば、そのカテゴリーの記事だけにする
$filtered_posts = $posts;
if ($current_category !== '') {
    $filtered_posts = array_filter($posts, function ($post) use ($current_category) {
        return $post['category'] === $current_category;
    });
}

// ---- 2. ページを調べる ----

// ページの数：記事の数 ÷ 9 を、切り上げる（12件なら2ページ）
$total_pages = (int) ceil(count($filtered_posts) / $posts_per_page);
$total_pages = max(1, $total_pages); // 記事が0件でも、1ページとして数える

// URL の ?page= の値を数字に変える。数字でなければ 1 にする
$current_page_number = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
if ($current_page_number === false) {
    $current_page_number = 1;
}

// 1〜最後のページの間に入れる（0 なら 1、99 なら最後のページになる）
$current_page_number = max(1, min($current_page_number, $total_pages));

// このページに出す記事だけを取り出す（2ページ目なら、10件目から9件）
$start         = ($current_page_number - 1) * $posts_per_page;
$visible_posts = array_slice($filtered_posts, $start, $posts_per_page);

// ---- 3. リンク先を作る ----

/**
 * ブログ一覧の URL を作る
 * 例：blog_list_url('料理', 2) → 'blog.php?category=（URL 用に変えた「料理」）&page=2'
 */
function blog_list_url($category, $page = 1)
{
    $params = [];

    if ($category !== '') {
        $params['category'] = $category;
    }
    if ($page > 1) {
        $params['page'] = $page; // 1ページ目には ?page= を付けない
    }

    // http_build_query()：日本語などを、URL で使える形に変えてつなげる
    return $params ? 'blog.php?' . http_build_query($params) : 'blog.php';
}

include __DIR__ . '/includes/header.php';

// パンくず：トップ ＞ ブログ一覧
$breadcrumbs = [
    ['label' => 'トップ',     'url' => 'index.php'],
    ['label' => 'ブログ一覧', 'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<div class="blog-list">

  <!-- ページの見出し（共通の部品） -->
  <h1 class="page-title">ブログ</h1>

  <!-- カテゴリーのボタン（選んでいるボタンに aria-current="true" を付ける） -->
  <nav class="blog-list__categories" aria-label="ブログのカテゴリー">
    <ul class="blog-list__category-list">
      <li>
        <a class="blog-list__category" href="<?php echo h(blog_list_url('')); ?>"<?php echo $current_category === '' ? ' aria-current="true"' : ''; ?>>ALL</a>
      </li>
      <?php foreach ($categories as $category) : ?>
        <li>
          <a class="blog-list__category" href="<?php echo h(blog_list_url($category)); ?>"<?php echo $category === $current_category ? ' aria-current="true"' : ''; ?>><?php echo h($category); ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <!-- 見えない見出し（読み上げソフトにだけ伝わる。h1 と記事カードの h3 の間をつなぐ） -->
  <h2 class="visually-hidden">記事一覧</h2>

  <!-- 記事カード（部品は includes/parts/post-card.php） -->
  <div class="blog-list__cards">
    <?php
    foreach ($visible_posts as $post) {
        include __DIR__ . '/includes/parts/post-card.php';
    }
    ?>
  </div>

  <!-- ページ送り（ページが2つ以上あるときだけ出す） -->
  <?php if ($total_pages > 1) : ?>
    <nav class="pagination" aria-label="ページ送り">
      <ul class="pagination__list">
        <?php for ($page = 1; $page <= $total_pages; $page++) : ?>
          <li>
            <a class="pagination__link" href="<?php echo h(blog_list_url($current_category, $page)); ?>" aria-label="<?php echo h($page); ?>ページ目"<?php echo $page === $current_page_number ? ' aria-current="page"' : ''; ?>><?php echo h($page); ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
