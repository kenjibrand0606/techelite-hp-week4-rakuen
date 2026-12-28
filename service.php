<?php
// ==============================
// サービスページ（楽園雅苑のサービス）
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = 'サービス';
$page_description = '楽園雅苑のサービスのご案内です。心と体を満たす至福の温泉体験をご用意しています。'; // （仮）

include __DIR__ . '/includes/header.php';

// パンくず：トップ ＞ サービス
$breadcrumbs = [
    ['label' => 'トップ',   'url' => 'index.php'],
    ['label' => 'サービス', 'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<div class="service">

  <!-- ページの見出し（共通の部品） -->
  <h1 class="page-title">楽園雅苑のサービス</h1>

  <!-- 温泉 -->
  <section class="service__section">

    <!-- 線つきの見出し（共通の部品） -->
    <h2 class="line-title">温泉</h2>

    <!-- キャッチコピー（service__br-sp は、スマホだけの改行） -->
    <p class="service__catch">癒しの源泉、<br class="service__br-sp">心と体を満たす至福の温泉体験</p>

    <p class="service__text">「楽園雅苑 - 桜庭温泉の隠れ家 -」では、自然の恵みに満ちた温泉を誇ります。当館の温泉は、大自然の地下深くから湧き出る温泉源を利用し、厳選された泉質が心と体を癒やします。その美しい湯色と温かさは、まるで天然の温もりを感じるかのよう。疲れた心と体を癒し、日々の喧騒から解放される贅沢な時間を提供します。楽園雅苑の温泉で、極上の癒しとリフレッシュをご体験ください。</p>

    <!-- 写真2枚（スマホでは縦、PC では横に並べる） -->
    <div class="service__photos">
      <img class="service__photo" src="images/service-onsen-1.jpg" alt="川沿いの露天風呂" width="580" height="368" loading="lazy">
      <img class="service__photo" src="images/service-onsen-2.jpg" alt="紅葉の見える露天風呂" width="580" height="368" loading="lazy">
    </div>

    <!-- 項目名と中身の表（共通の部品）。dt が項目名、dd が中身。1行ずつ div で包む -->
    <dl class="info-table">
      <div class="info-table__row">
        <dt class="info-table__name">泉質</dt>
        <dd class="info-table__body">
          <p>「桜庭温泉」の泉質は、硫黄泉とナトリウム・カルシウム硫酸塩泉が混ざり合った特別な組み合わせです。硫黄の特有の香りと透明感のある湯色が特徴で、温泉浴後に肌がつるつるになる感覚を提供します。</p>
        </dd>
      </div>
      <div class="info-table__row">
        <dt class="info-table__name">効能</dt>
        <dd class="info-table__body">
          <!-- 行の先頭の「・」は、css/style.css で付ける -->
          <ul class="info-table__list">
            <li class="info-table__item">疲労回復: 泉質の特性から、疲れた筋肉をほぐし、日々のストレスや疲れを和らげます。</li>
            <li class="info-table__item">皮膚の健康: 温泉のミネラルが肌に潤いを与え、肌トラブルを緩和します。</li>
            <li class="info-table__item">血行促進: 温まった温泉効果で血行が促進され、身体全体をリフレッシュします。</li>
            <li class="info-table__item">神経のリラックス: 温かい泉質が神経を鎮め、リラックスした状態をもたらします。</li>
          </ul>
          <p>このような泉質と効能は、体のリラックスやリフレッシュに役立ちます。</p>
        </dd>
      </div>
    </dl>

  </section>

  <?php
  // お部屋のデータ（$rooms）を読み込む
  require_once __DIR__ . '/includes/rooms-data.php';
  ?>

  <!-- 施設情報 -->
  <section class="service__section">
    <h2 class="line-title">施設情報</h2>

    <!-- 客室（小見出しは共通の部品） -->
    <h3 class="sub-title">客室</h3>

    <!-- 1文ずつ span で包む。PC では1文ずつ改行し、スマホでは続けて書く（css/style.css で切り替える） -->
    <!-- span と span の間で改行すると、よぶんな空白が入るので、つなげて書く -->
    <p class="service__text service__text--center"><span class="service__line">プレミアスィート、デラックスルーム、スタンダードルームの豊富な選択肢。</span><span class="service__line">快適なベッドとモダンな設備完備。</span><span class="service__line">自然の風景を望む客室や温泉露天風呂付き客室をご用意しております。</span></p>

    <!-- 部屋の写真（部屋を増やすときは includes/rooms-data.php に足す） -->
    <div class="service__rooms">
      <?php foreach ($rooms as $room) : ?>
        <img class="service__room-photo" src="<?php echo h($room['image']); ?>" alt="<?php echo h($room['alt']); ?>" width="380" height="280" loading="lazy">
      <?php endforeach; ?>
    </div>

    <!-- 共通のボタン（TOP のプランのセクションに移動する） -->
    <a class="link-button" href="index.php#plan">
      宿泊プランを見る
      <img class="link-button__arrow" src="images/arrow-gold.png" alt="" width="22" height="7" loading="lazy">
    </a>

    <!-- レストラン・ダイニング（service__block は、上の部分との間をあける箱） -->
    <div class="service__block">
      <h3 class="sub-title">レストラン・ダイニング</h3>

      <!-- 客室の説明文と同じく、span と span はつなげて書く -->
      <p class="service__text service__text--center"><span class="service__line">地元の食材を使用した料理を楽しめるレストラン。</span><span class="service__line">お部屋食や個室も用意され、贅沢な食体験を提供。</span></p>

      <!-- 写真2枚（service__photos--short は、写真の下のすき間を短くする印） -->
      <div class="service__photos service__photos--short">
        <img class="service__photo" src="images/service-restaurant-1.jpg" alt="座卓が並ぶ和風の個室" width="580" height="368" loading="lazy">
        <img class="service__photo" src="images/service-restaurant-2.jpg" alt="お造りや天ぷら、すき焼きなどが並ぶ和食の膳" width="580" height="368" loading="lazy">
      </div>

      <!-- 営業時間（スマホでは、ラストオーダーを次の行に送る） -->
      <ul class="service__hours">
        <li class="service__hours-item">
          <span class="service__hours-part">朝食7:00 ~ 10:00</span>
          <span class="service__hours-part">(ラストオーダー 9:30)</span>
        </li>
        <li class="service__hours-item">
          <span class="service__hours-part">ランチ11:30 ~ 14:00</span>
          <span class="service__hours-part">(ラストオーダー 13:30)</span>
        </li>
        <li class="service__hours-item">
          <span class="service__hours-part">ディナー18:00 ~ 21:00</span>
          <span class="service__hours-part">(ラストオーダー 20:30)</span>
        </li>
      </ul>

      <!-- 注意書き -->
      <p class="service__note">※ 営業時間は季節や施設の状況によって変更される場合がございますので、事前にご確認ください。</p>
    </div>

  </section>

  <!-- その他施設・サービス -->
  <section class="service__section">
    <h2 class="line-title">その他施設・サービス</h2>

    <!-- 会議室、イベントスペース -->
    <h3 class="sub-title">会議室、イベントスペース</h3>
    <div class="service__photos">
      <img class="service__photo" src="images/service-hall-1.jpg" alt="座椅子と座卓が並ぶ大広間" width="580" height="368" loading="lazy">
      <img class="service__photo" src="images/service-hall-2.jpg" alt="和風の照明と丸窓がある広い和室" width="580" height="368" loading="lazy">
    </div>

    <!-- マッサージ -->
    <div class="service__block">
      <h3 class="sub-title">マッサージ</h3>
      <div class="service__photos">
        <img class="service__photo" src="images/service-massage-1.jpg" alt="マッサージチェアが並ぶ部屋" width="580" height="368" loading="lazy">
        <img class="service__photo" src="images/service-massage-2.jpg" alt="緑の見える窓辺に施術用のベッドが2台並ぶ部屋" width="580" height="368" loading="lazy">
      </div>
    </div>

  </section>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
