<?php
// ==============================
// ブログ一覧のページ
// ・カテゴリーで絞り込む：blog.php?category=観光地
// ・ページを送る        ：blog.php?page=2
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = 'ブログ一覧';
$page_description = '楽園雅苑のブログの一覧です。観光地や温泉の豆知識、料理についてご紹介します。'; // （仮）

// ページ送りの関数（get_page_number() と page_url()）を、header.php より先に使うので、ここで読み込む
require_once __DIR__ . '/includes/functions.php';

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

// URL の ?page= を確かめて、今のページの番号を決める（0 や abc なら 1、99 なら最後のページになる）
$current_page_number = get_page_number($total_pages);

// このページに出す記事だけを取り出す（2ページ目なら、10件目から9件）
$start         = ($current_page_number - 1) * $posts_per_page;
$visible_posts = array_slice($filtered_posts, $start, $posts_per_page);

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
        <a class="blog-list__category" href="<?php echo h(page_url('blog.php')); ?>"<?php echo $current_category === '' ? ' aria-current="true"' : ''; ?>>ALL</a>
      </li>
      <?php foreach ($categories as $category) : ?>
        <li>
          <a class="blog-list__category" href="<?php echo h(page_url('blog.php', ['category' => $category])); ?>"<?php echo $category === $current_category ? ' aria-current="true"' : ''; ?>><?php echo h($category); ?></a>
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

  <!-- ページ送り（部品は includes/parts/pagination.php。ページが2つ以上あるときだけ出る） -->
  <?php
  $pagination_file   = 'blog.php';
  $pagination_params = ['category' => $current_category]; // ページを送っても、カテゴリーを残す
  include __DIR__ . '/includes/parts/pagination.php';
  ?>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
