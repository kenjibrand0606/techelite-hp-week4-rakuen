<?php
// ==============================
// 全ページ共通のヘッダー（<!DOCTYPE html> から <main> まで）
//
// 使い方：各ページの先頭で、タイトルと説明文を決めてから読み込む
//   $page_title       = '運営会社';
//   $page_description = '楽園雅苑の運営会社のご案内です。';
//   include __DIR__ . '/includes/header.php';
// ==============================

// h() と current_page() を使えるようにする
require_once __DIR__ . '/functions.php';

// サイト名
$site_name = '楽園雅苑';

// タイトル：決めてあれば「ページ名｜サイト名」、なければサイト名だけ
$head_title = !empty($page_title) ? $page_title . '｜' . $site_name : $site_name;

// 説明文：決めてなければサイト名にする
$head_description = !empty($page_description) ? $page_description : $site_name;

// グローバルナビの項目（メニューを直すときは、ここだけ直す。フッターでも使う）
$global_nav = [
    ['label' => 'お部屋',             'url' => 'index.php#room'],   // （仮）リンク先はメンターに確認中
    ['label' => 'プラン',             'url' => 'index.php#plan'],   // （仮）
    ['label' => '四季',               'url' => 'index.php#season'], // （仮）
    ['label' => 'アクセス',           'url' => 'index.php#access'], // （仮）
    ['label' => '楽園雅苑のサービス', 'url' => 'service.php'],      // （仮）
];

// TOP は写真に重なるヘッダー、下層ページは濃いグレーの帯にする
$header_class = (current_page() === 'index.php') ? 'header--top' : 'header--sub';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo h($head_title); ?></title>
  <meta name="description" content="<?php echo h($head_description); ?>">

  <!-- Google Fonts：Noto Serif JP（太さ 400・700） -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;700&amp;display=swap">

  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header <?php echo h($header_class); ?>">
  <div class="header__inner">

    <!-- ロゴ -->
    <a class="header__logo" href="index.php">
      <img class="header__logo-image" src="images/logo-white.png" alt="楽園雅苑" width="150" height="59">
    </a>

    <!-- ハンバーガーボタン（スマホ用）。開け閉めは js/main.js で行う -->
    <button class="hamburger" type="button" aria-label="メニューを開く" aria-expanded="false" aria-controls="header-menu">
      <span class="hamburger__line"></span>
      <span class="hamburger__line"></span>
      <span class="hamburger__line"></span>
      <span class="hamburger__text">menu</span>
    </button>

    <!-- メニュー（スマホでは全画面、PC では横並び） -->
    <div class="header__menu" id="header-menu">
      <nav class="global-nav" aria-label="メインメニュー">
        <ul class="global-nav__list">
          <?php foreach ($global_nav as $nav_item) : ?>
            <?php $is_current = ($nav_item['url'] === current_page()); // 今のページと同じ項目か ?>
            <li class="global-nav__item">
              <a class="global-nav__link<?php echo $is_current ? ' is-current' : ''; ?>" href="<?php echo h($nav_item['url']); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>><?php echo h($nav_item['label']); ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>

    <!-- 予約ボタン（いつも表示。スマホではロゴの右、PC ではメニューの右に css/style.css で並べる） -->
    <a class="reserve-button" href="contact.php">予約</a>

  </div>
</header>

<main class="main">
