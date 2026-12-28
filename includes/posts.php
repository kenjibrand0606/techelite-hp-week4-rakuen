<?php
// ==============================
// ブログの記事のデータ（TOP とブログ一覧で使う）
//
// 使い方：
//   require_once __DIR__ . '/includes/posts.php';
//
// 記事を足すとき：$posts のどこに書いてもよい（下で、日付の新しい順に並べかえる）
// ・id は、ほかの記事と重ならない数字にする（次に足す記事は 13）
// ・url の ?id= のあとの数字は、id と同じにする（ブログ詳細で、どの記事かを見分けるため）
// ==============================

$posts = [
    [
        'id'       => 1, // 記事の番号
        'url'      => 'blog-detail.php?id=1', // 記事のページ
        'image'    => 'images/blog-1.jpg',
        'alt'      => '湯けむりの立つ地獄の景色', // 写真の説明
        'date'     => '2023-10-15', // （仮）「年-月-日」の形で書く。画面には 2023/10/15 と出る
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '観光地',
    ],
    [
        'id'       => 2,
        'url'      => 'blog-detail.php?id=2',
        'image'    => 'images/blog-2.jpg',
        'alt'      => '温泉につかる2匹のさる',
        'date'     => '2023-09-20', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '豆知識',
    ],
    [
        'id'       => 3,
        'url'      => 'blog-detail.php?id=3',
        'image'    => 'images/blog-3.jpg',
        'alt'      => '器に料理を盛り付ける手元',
        'date'     => '2023-08-05', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '料理',
    ],

    // ここから下の9件は、ページ送りを試すための仮の記事
    [
        'id'       => 4,
        'url'      => 'blog-detail.php?id=4',
        'image'    => 'images/blog-1.jpg',
        'alt'      => '湯けむりの立つ地獄の景色',
        'date'     => '2023-07-10', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '観光地',
    ],
    [
        'id'       => 5,
        'url'      => 'blog-detail.php?id=5',
        'image'    => 'images/blog-2.jpg',
        'alt'      => '温泉につかる2匹のさる',
        'date'     => '2023-06-25', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '豆知識',
    ],
    [
        'id'       => 6,
        'url'      => 'blog-detail.php?id=6',
        'image'    => 'images/blog-3.jpg',
        'alt'      => '器に料理を盛り付ける手元',
        'date'     => '2023-06-05', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '料理',
    ],
    [
        'id'       => 7,
        'url'      => 'blog-detail.php?id=7',
        'image'    => 'images/blog-1.jpg',
        'alt'      => '湯けむりの立つ地獄の景色',
        'date'     => '2023-05-20', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '観光地',
    ],
    [
        'id'       => 8,
        'url'      => 'blog-detail.php?id=8',
        'image'    => 'images/blog-2.jpg',
        'alt'      => '温泉につかる2匹のさる',
        'date'     => '2023-05-01', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '豆知識',
    ],
    [
        'id'       => 9,
        'url'      => 'blog-detail.php?id=9',
        'image'    => 'images/blog-3.jpg',
        'alt'      => '器に料理を盛り付ける手元',
        'date'     => '2023-04-15', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '料理',
    ],
    [
        'id'       => 10,
        'url'      => 'blog-detail.php?id=10',
        'image'    => 'images/blog-1.jpg',
        'alt'      => '湯けむりの立つ地獄の景色',
        'date'     => '2023-03-28', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '観光地',
    ],
    [
        'id'       => 11,
        'url'      => 'blog-detail.php?id=11',
        'image'    => 'images/blog-2.jpg',
        'alt'      => '温泉につかる2匹のさる',
        'date'     => '2023-03-10', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '豆知識',
    ],
    [
        'id'       => 12,
        'url'      => 'blog-detail.php?id=12',
        'image'    => 'images/blog-3.jpg',
        'alt'      => '器に料理を盛り付ける手元',
        'date'     => '2023-02-20', // （仮）
        'title'    => 'ブログタイトルブログタイトルブログタイトルブログタイトル', // （仮）
        'category' => '料理',
    ],
];

// 日付の新しい順に並べかえる
// strcmp() は2つの文字をくらべる関数。$b を先に書くと、新しい日付が上に来る
usort($posts, function ($a, $b) {
    return strcmp($b['date'], $a['date']);
});
