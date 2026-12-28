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

<!-- 四季（メニューの「四季」を押すと、id="season" のここに移動する） -->
<section class="season" id="season">

  <!-- 見出しと説明文 -->
  <div class="season__inner">
    <h2 class="section-title">
      <span class="section-title__ja">四季</span>
      <span class="section-title__en" lang="en">seasons</span>
    </h2>

    <p class="season__lead">「楽園雅苑」は、大分県自然の美しさが四季折々に変化する場所です。春には桜花が舞い、夏には新緑が輝き、秋には紅葉が魅了し、冬には雪景色が広がります。四季折々の風景や風味を楽しむためのアクティビティや特別なイベントが用意されています。どの季節に訪れても、自然の美しさに囲まれた楽園で贅沢なひとときを過ごしませんか？</p>
  </div>

  <!-- 上の写真3枚と雲の模様（重ねる位置は css/style.css で決める。雲は飾りなので alt は空にする） -->
  <div class="season__collage">
    <img class="season__photo season__photo--autumn" src="images/season-1.jpg" alt="紅葉した山が水面に映る池" width="1020" height="536" loading="lazy">
    <img class="season__photo season__photo--summer" src="images/season-2.jpg" alt="新緑に囲まれた滝" width="230" height="300" loading="lazy">
    <img class="season__photo season__photo--winter" src="images/season-3.jpg" alt="雪の積もった露天風呂と、明かりのともる建物" width="586" height="338" loading="lazy">
    <img class="season__cloud season__cloud--right" src="images/deco-cloud-1.png" alt="" width="211" height="93" loading="lazy">
    <img class="season__cloud season__cloud--left" src="images/deco-cloud-2.png" alt="" width="155" height="55" loading="lazy">
  </div>

  <!-- 下の列の写真5枚（画面からはみ出した左右の端は切る） -->
  <div class="season__strip">
    <img class="season__strip-photo" src="images/season-strip-1.jpg" alt="切り立った岩山と、川沿いに咲く桜" width="340" height="244" loading="lazy">
    <img class="season__strip-photo" src="images/season-strip-2.jpg" alt="大きな岩壁に沿った遊歩道と、緑の里山" width="340" height="244" loading="lazy">
    <img class="season__strip-photo" src="images/season-strip-3.jpg" alt="霧氷の付いた木と、雪をかぶった山" width="340" height="244" loading="lazy">
    <img class="season__strip-photo" src="images/season-strip-4.jpg" alt="菜の花畑と、丘に立つ1本の木" width="340" height="244" loading="lazy">
    <img class="season__strip-photo" src="images/season-strip-5.jpg" alt="木の屋根の下から見える、朝霧の湖と紅葉" width="340" height="244" loading="lazy">
  </div>

  <!-- 共通のボタン（ほかのセクションでも、文字とリンク先を変えて使い回す） -->
  <div class="season__button">
    <a class="link-button" href="service.php">
      楽園雅苑のサービス
      <img class="link-button__arrow" src="images/arrow-gold.png" alt="" width="22" height="7" loading="lazy">
    </a>
  </div>

</section>

<!-- アクセス（メニューの「アクセス」を押すと、id="access" のここに移動する） -->
<section class="access" id="access">

  <!-- 共通の見出し -->
  <div class="access__inner">
    <h2 class="section-title">
      <span class="section-title__ja">アクセス</span>
      <span class="section-title__en" lang="en">access</span>
    </h2>
  </div>

  <!-- Google マップ（「共有」→「地図を埋め込む」のコード。大きさは css/style.css で決める） -->
  <iframe class="access__map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26657.71604231268!2d131.3492807961644!3d33.174997153949185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3546b15d4081bd39%3A0x3353f0a4a0b6def7!2z44CSODc5LTU0MjUg5aSn5YiG55yM55Sx5biD5biC5bqE5YaF55S65riV!5e0!3m2!1sja!2sjp!4v1798422018772!5m2!1sja!2sjp" title="楽園雅苑の地図" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>

  <div class="access__body">

    <!-- ロゴと住所（スマホでは縦、PC では横に並べる） -->
    <div class="access__info">
      <img class="access__logo" src="images/logo-gold.png" alt="楽園雅苑" width="170" height="67" loading="lazy">
      <!-- 住所は、スマホでは2行、PC では1行にする -->
      <address class="access__address">
        <span class="access__address-line">〒879-5425</span>
        <span class="access__address-line">大分県由布市　庄内町渕</span>
      </address>
    </div>

    <!-- 説明文 -->
    <div class="access__text">
      <p class="access__paragraph">当宿からのアクセスは便利で、お車や公共交通機関をご利用いただけます。</p>
      <p class="access__paragraph">自家用車をご利用の場合、ご宿泊の方には無料の駐車場がご用意されております。</p>
      <p class="access__paragraph">公共交通機関をご利用の場合、最寄り駅からはバス、タクシー、またはレンタサイクルを利用してお越しいただけます。</p>
    </div>

  </div>
</section>

<?php
// ブログの記事のデータ（$posts）を読み込む
require_once __DIR__ . '/includes/posts.php';
?>

<!-- ブログ（新しい記事を3件だけ出す） -->
<section class="blog">
  <div class="blog__inner">

    <!-- 共通の見出し -->
    <h2 class="section-title">
      <span class="section-title__ja">ブログ</span>
      <span class="section-title__en" lang="en">blog</span>
    </h2>

    <!-- 記事カード（部品は includes/parts/post-card.php） -->
    <div class="blog__cards">
      <?php
      // array_slice($posts, 0, 3)：配列の最初から3件だけを取り出す
      foreach (array_slice($posts, 0, 3) as $post) {
          include __DIR__ . '/includes/parts/post-card.php';
      }
      ?>
    </div>

    <!-- 共通のボタン -->
    <div class="blog__button">
      <a class="link-button" href="blog.php">
        ブログ一覧はこちら
        <img class="link-button__arrow" src="images/arrow-gold.png" alt="" width="22" height="7" loading="lazy">
      </a>
    </div>

  </div>
</section>

<?php
// お知らせのデータ（$news_list）を読み込む
require_once __DIR__ . '/includes/news-data.php';
?>

<!-- お知らせ（新しいものを3件だけ出す） -->
<section class="news">
  <div class="news__inner">

    <!-- 共通の見出し -->
    <h2 class="section-title">
      <span class="section-title__ja">お知らせ</span>
      <span class="section-title__en" lang="en">news</span>
    </h2>

    <!-- お知らせの一覧（1件分の部品は includes/parts/news-item.php） -->
    <ul class="news-list">
      <?php
      // array_slice($news_list, 0, 3)：配列の最初から3件だけを取り出す
      foreach (array_slice($news_list, 0, 3) as $news) {
          include __DIR__ . '/includes/parts/news-item.php';
      }
      ?>
    </ul>

    <!-- 共通のボタン -->
    <div class="news__button">
      <a class="link-button" href="news.php">
        お知らせ一覧はこちら
        <img class="link-button__arrow" src="images/arrow-gold.png" alt="" width="22" height="7" loading="lazy">
      </a>
    </div>

  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
