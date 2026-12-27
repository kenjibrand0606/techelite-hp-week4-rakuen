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
