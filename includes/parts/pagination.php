<?php
// ==============================
// ページ送りの部品（ブログ一覧・お知らせ一覧で使う）
//
// 使い方：次の4つを決めてから読み込む
//   $total_pages         : ページの数
//   $current_page_number : 今のページの番号（get_page_number($total_pages) で決める）
//   $pagination_file     : リンク先のファイル（例：'blog.php'）
//   $pagination_params   : ページを送っても残したい値（例：['category' => '料理']）。なければ [] にする
//   include __DIR__ . '/includes/parts/pagination.php';
//
// ※ get_page_number() と page_url() は includes/functions.php にある
// ※ h() を使うので、必ず header.php のあとに読み込む
// ※ 見た目は css/style.css の「21. 共通のページ送り」にある
// ==============================

// ページが2つ以上あるときだけ出す
if ($total_pages > 1) :
?>
<nav class="pagination" aria-label="ページ送り">
  <ul class="pagination__list">
    <?php // 今のページに aria-current="page" を付ける（css で色を変える目印） ?>
    <?php for ($page = 1; $page <= $total_pages; $page++) : ?>
      <li>
        <a class="pagination__link" href="<?php echo h(page_url($pagination_file, $pagination_params, $page)); ?>" aria-label="<?php echo h($page); ?>ページ目"<?php echo $page === $current_page_number ? ' aria-current="page"' : ''; ?>><?php echo h($page); ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>
