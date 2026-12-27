<?php
// ==============================
// TOP ページ
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = ''; // TOP は空にする（タイトルは「楽園雅苑」だけになる）
$page_description = '大分の自然環境と共に、身も心も癒やされる至福のひとときを提供します。';

include __DIR__ . '/includes/header.php';
?>

<!-- ヒーロー（メインの写真とキャッチコピー） -->
<section class="hero">

  <!-- 写真（最初に見える大事な写真なので、fetchpriority で先に読み込む） -->
  <img class="hero__image" src="images/top-hero.jpg" alt="鯉が泳ぐ池のある日本庭園と、明かりのともる宿の建物" width="1440" height="900" fetchpriority="high">

  <!-- 文字（hero__br-sp は、スマホだけの改行） -->
  <div class="hero__body">
    <h1 class="hero__title">大自然と調和する、<br class="hero__br-sp">極上の癒し。</h1>
    <p class="hero__text">大分の自然環境と共に、<br>身も心も癒やされる<br class="hero__br-sp">至福のひとときを提供します。</p>
  </div>

  <!-- 縦書きの SCROLL（PC だけに表示。飾りなので、読み上げソフトには読ませない） -->
  <p class="hero__scroll" aria-hidden="true">SCROLL</p>

</section>

<!-- 楽園雅苑の紹介 -->
<section class="intro">
  <div class="intro__inner">

    <!-- 見出し（金色の「楽園雅苑」の画像）と説明文 -->
    <div class="intro__body">
      <h2 class="intro__title">
        <img class="intro__title-image" src="images/logo-gold.png" alt="楽園雅苑" width="260" height="102">
      </h2>
      <p class="intro__text">自然美に囲まれた楽園で、<br>贅沢な癒しのひとときを<br>お過ごしください。</p>
    </div>

    <!-- 写真2枚（あとに書いた小さな写真が、手前に重なる） -->
    <!-- loading="lazy"：画面に近づいてから読み込む -->
    <div class="intro__photos">
      <img class="intro__photo intro__photo--large" src="images/about-1.jpg" alt="庭の紅葉が床に映りこむ和室" width="610" height="460" loading="lazy">
      <img class="intro__photo intro__photo--small" src="images/about-2.jpg" alt="お造りや椀物が並ぶ和食の膳" width="250" height="250" loading="lazy">
    </div>

  </div>
</section>

<?php
// お部屋の一覧（部屋の名前・写真・文章・値段・時間を直すときは、ここだけ直す）
// 「お部屋」と「プラン」の2つのセクションで使う
$rooms = [
    [
        'id'    => 'standard', // タブとカードを結びつける名前（半角英字）
        'name'  => 'スタンダードルーム',
        'title' => '自然のぬくもり',
        'image' => 'images/room-standard.jpg',
        'alt'   => '大きな窓から庭の緑が見える和室',
        'text'  => '「自然のぬくもり」スタンダードルームは、自然との共感を感じるお部屋です。山の景色を楽しむことができ、ナチュラルリトリートプランには朝食が含まれています。心地よいぬくもりとくつろぎのひとときを提供します。',
        'price'     => '30,000円/1部屋', // 一泊の値段
        'check_in'  => '16:00', // チェックイン時間
        'check_out' => '10:00', // チェックアウト時間
    ],
    [
        'id'    => 'deluxe',
        'name'  => 'デラックスルーム',
        'title' => '静寂の庭園',
        'image' => 'images/room-deluxe.jpg',
        'alt'   => '障子の向こうに庭が見える、座卓のある広い和室',
        'text'  => '「静寂の庭園」デラックスルームは、静寂と美しさに包まれた部屋です。個別の温泉ビューバルコニーからは、美しい庭園と温泉の景色が広がります。ロマンティックゲットアウェイプランで、特別なひとときを過ごしましょう。',
        'price'     => '50,000円/1部屋', // 一泊の値段
        'check_in'  => '14:00', // チェックイン時間
        'check_out' => '12:00', // チェックアウト時間
    ],
    [
        'id'    => 'premium',
        'name'  => 'プレミアスィート',
        'title' => '桜花の調べ',
        'image' => 'images/room-premium.jpg',
        'alt'   => '一枚板の長いテーブルと椅子が並び、奥に小上がりが見える部屋',
        'text'  => '「桜花の調べ」プレミアスィートは、最高級のラグジュアリーを追求した特別なお部屋です。広々とした空間に、温泉露天風呂が設けられ、そこからは四季折々の美しい景色を楽しむことができます。',
        'price'     => '100,000円', // 一泊の値段
        'check_in'  => '15:00', // チェックイン時間
        'check_out' => '11:00', // チェックアウト時間
    ],
];
?>

<!-- お部屋（メニューの「お部屋」を押すと、id="room" のここに移動する） -->
<section class="room" id="room">
  <div class="room__inner">

    <!-- 右上の波の模様（飾りなので alt は空にする） -->
    <img class="section-deco section-deco--wave" src="images/deco-wave.png" alt="" width="241" height="128" loading="lazy">

    <!-- 共通の見出し（ほかのセクションでも、文字を変えて使い回す） -->
    <h2 class="section-title">
      <span class="section-title__ja">お部屋</span>
      <span class="section-title__en" lang="en">room</span>
    </h2>

    <p class="room__lead">「楽園雅苑」の豪華なお部屋は、大分県自然の美しさと格式の高いサービスが調和した完璧な空間を提供します。桜花の調べが響くプレミアスィート、静寂の庭園に囲まれたデラックスルーム、そして自然のぬくもりを感じるスタンダードルーム。どの部屋も極上の癒しとくつろぎがお待ちしております。贅沢な温泉体験と非日常のくつろぎをお楽しみください。</p>

    <!-- タブ（切り替えは js/main.js で行う） -->
    <div class="room__tabs" role="tablist" aria-label="お部屋の種類">
      <?php foreach ($rooms as $index => $room) : ?>
        <?php $is_selected = ($index === 0); // 最初の部屋（スタンダードルーム）を選んでおく ?>
        <button class="room__tab" type="button" role="tab" id="room-tab-<?php echo h($room['id']); ?>" aria-controls="room-panel-<?php echo h($room['id']); ?>" aria-selected="<?php echo $is_selected ? 'true' : 'false'; ?>"<?php echo $is_selected ? '' : ' tabindex="-1"'; ?>>
          <span class="room__tab-name"><?php echo h($room['name']); ?></span>
          <span class="room__tab-title">- <?php echo h($room['title']); ?> -</span>
        </button>
      <?php endforeach; ?>
    </div>

    <!-- カード（選ばれていない部屋は hidden で隠す） -->
    <?php foreach ($rooms as $index => $room) : ?>
      <div class="room__card" role="tabpanel" id="room-panel-<?php echo h($room['id']); ?>" aria-labelledby="room-tab-<?php echo h($room['id']); ?>" tabindex="0"<?php echo ($index === 0) ? '' : ' hidden'; ?>>
        <img class="room__photo" src="<?php echo h($room['image']); ?>" alt="<?php echo h($room['alt']); ?>" width="1200" height="650" loading="lazy">
        <div class="room__body">
          <h3 class="room__card-title"><?php echo h($room['title']); ?></h3>
          <p class="room__card-text"><?php echo h($room['text']); ?></p>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
</section>

<!-- プラン（メニューの「プラン」を押すと、id="plan" のここに移動する） -->
<section class="plan" id="plan">
  <div class="plan__inner">

    <!-- 右上の市松模様（飾りなので alt は空にする） -->
    <img class="section-deco section-deco--ichimatsu" src="images/deco-ichimatsu.png" alt="" width="235" height="78" loading="lazy">

    <!-- 共通の見出し -->
    <h2 class="section-title">
      <span class="section-title__ja">プラン</span>
      <span class="section-title__en" lang="en">plan</span>
    </h2>

    <!-- カード（お部屋のセクションで作った $rooms を使い回す） -->
    <div class="plan__cards">
      <?php foreach ($rooms as $room) : ?>
        <div class="plan__card">
          <h3 class="plan__name">
            <span class="plan__name-main"><?php echo h($room['name']); ?></span>
            <span class="plan__name-sub">- <?php echo h($room['title']); ?> -</span>
          </h3>
          <!-- PC で行の先頭に付く「・」は、css/style.css で付ける -->
          <ul class="plan__list">
            <li class="plan__item">一泊の値段 : <?php echo h($room['price']); ?></li>
            <li class="plan__item">チェックイン時間 : <?php echo h($room['check_in']); ?></li>
            <li class="plan__item">チェックアウト時間 : <?php echo h($room['check_out']); ?></li>
          </ul>
          <!-- 予約ボタン（ヘッダーと同じ部品。aria-label は、どの部屋の予約かを読み上げソフトに伝える） -->
          <a class="reserve-button reserve-button--wide" href="contact.php" aria-label="<?php echo h($room['name']); ?>を予約">予約</a>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
