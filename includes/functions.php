<?php
// ==============================
// 全ページで使う関数をまとめたファイル
// ==============================

/**
 * 文字を安全に画面へ出す（XSS 対策）
 * < や > や " などの記号を、ただの文字として表示される形に変える
 * 使い方：<?php echo h($page_title); ?>
 */
function h($text)
{
    // ENT_QUOTES：「"」と「'」の両方を変える
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/**
 * 今開いているページのファイル名を返す
 * 例：about.php を開いているとき → 'about.php'
 */
function current_page()
{
    // basename()：フォルダの部分を取りのぞき、ファイル名だけにする
    return basename($_SERVER['PHP_SELF']);
}

/**
 * URL の ?page= を確かめて、正しいページの番号を返す（ブログ一覧・お知らせ一覧で使う）
 * ・数字でないときは 1 にする
 * ・0 やマイナスは 1、大きすぎる数字は最後のページにする
 * 使い方：$current_page_number = get_page_number($total_pages);
 */
function get_page_number($total_pages)
{
    // ?page= の値を数字に変える。数字でなければ false になる
    $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
    if ($page === false) {
        $page = 1;
    }

    // 1〜最後のページの間に入れる
    return max(1, min($page, $total_pages));
}

/**
 * ページ送りのリンク先を作る（ブログ一覧・お知らせ一覧で使う）
 * $params には、ページを送っても残したい値を入れる（ブログ一覧のカテゴリーなど）。空の値は付けない
 * 例：page_url('news.php', [], 2)                    → 'news.php?page=2'
 * 例：page_url('blog.php', ['category' => '料理'], 2) → 'blog.php?category=（URL 用に変えた「料理」）&page=2'
 */
function page_url($file, $params = [], $page = 1)
{
    // 空の値を取りのぞく（カテゴリーが ALL のとき、?category= を付けないため）
    $params = array_filter($params, function ($value) {
        return $value !== '';
    });

    if ($page > 1) {
        $params['page'] = $page; // 1ページ目には ?page= を付けない
    }

    // http_build_query()：日本語などを、URL で使える形に変えてつなげる
    return $params ? $file . '?' . http_build_query($params) : $file;
}
