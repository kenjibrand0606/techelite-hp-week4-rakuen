<?php
// ==============================
// ご予約のページ（入力の画面）
// 「送信する」を押すと、confirm.php へ送る
// まちがいがあると、confirm.php からこの画面に戻ってくる（入力した値とエラーを出す）
// ==============================

// ページのタイトルと説明文（header.php で使う）
$page_title       = 'ご予約';
$page_description = '楽園雅苑のご予約のフォームです。宿泊プラン・日付・人数などをご記入ください。'; // （仮）

// 項目名（$contact_labels）と、選ぶ欄の中身（$plan_options など）を読み込む
require_once __DIR__ . '/includes/contact-data.php';

// セッションとトークンの関数を読み込んで、セッションを始める
// ※ 画面に何かを出す前に始めるので、header.php より先に書く
require_once __DIR__ . '/includes/contact-check.php';
start_contact_session();

// 欄に入れておく値：前に入力した値がセッションにあれば使い、なければ空にする
$values = $_SESSION['contact_values'] ?? array_fill_keys(array_keys($contact_labels), '');

// エラーの文：1回出したら、セッションから消す（読み込み直すと、エラーが消えるようにする）
$errors = $_SESSION['contact_errors'] ?? [];
unset($_SESSION['contact_errors']);

// 「もう一度入力してください」の印：トークンが合わずに戻ってきたときだけ付いている。これも1回出したら消す
$is_retry = !empty($_SESSION['contact_retry']);
unset($_SESSION['contact_retry']);

// 前の予約の「完了した」という印を消す（ここから、新しい予約が始まるため）
unset($_SESSION['contact_done']);

include __DIR__ . '/includes/header.php';

// パンくず：トップ ＞ ご予約
$breadcrumbs = [
    ['label' => 'トップ', 'url' => 'index.php'],
    ['label' => 'ご予約', 'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<div class="contact">

  <!-- ページの見出し（共通の部品） -->
  <h1 class="page-title">ご予約</h1>

  <p class="contact__lead">「楽園雅苑 - 桜庭温泉の隠れ家 -」へのご予約、心よりお待ちしております。お手数をおかけいたしますが、以下のフォームに必要事項をご記入の上、ご送信ください。</p>

  <hr class="contact__line">

  <?php if ($is_retry) : // Figma にない文（仮） ?>
    <p class="contact__retry" role="alert">お手数ですが、もう一度入力してください。</p>
  <?php endif; ?>

  <?php if ($errors) : // 目で見る人には赤い欄で分かるので、読み上げソフトにだけ伝える ?>
    <p class="visually-hidden" role="alert">入力内容に誤りがあります。エラーの欄をご確認ください。</p>
  <?php endif; ?>

  <!-- 入力欄の部品は includes/parts/form-input.php、選ぶ欄の部品は includes/parts/form-select.php -->
  <!-- novalidate：ブラウザのチェックを止める（confirm.php でまとめてチェックするため） -->
  <form class="form" action="confirm.php" method="post" novalidate>
    <!-- トークン（合い言葉）：この画面から送られたことを、confirm.php で確かめる -->
    <input type="hidden" name="csrf_token" value="<?php echo h(get_csrf_token()); ?>">

    <div class="form__body">

      <?php
      // お名前・メールアドレス・電話番号
      foreach ([
          ['name' => 'full_name', 'type' => 'text',  'autocomplete' => 'name'],
          ['name' => 'email',     'type' => 'email', 'autocomplete' => 'email'],
          ['name' => 'tel',       'type' => 'tel',   'autocomplete' => 'tel'],
      ] as $input) {
          $input['label']    = $contact_labels[$input['name']];
          $input['required'] = true;
          include __DIR__ . '/includes/parts/form-input.php';
      }
      ?>

      <!-- ご住所：fieldset と legend で、4つの欄が「ご住所」のまとまりだと伝える -->
      <fieldset class="form__group">
        <legend class="form__legend">ご住所<span class="form__required" aria-hidden="true">＊</span></legend>
        <div class="form__group-body">
          <?php
          foreach ([
              ['name' => 'postal_code',  'autocomplete' => 'postal-code', 'inputmode' => 'numeric'],
              ['name' => 'prefecture',   'autocomplete' => 'address-level1'],
              ['name' => 'city',         'autocomplete' => 'address-level2'],
              ['name' => 'address_line', 'autocomplete' => 'address-line1'],
          ] as $input) {
              $input['label']    = $contact_labels[$input['name']];
              $input['type']     = 'text';
              $input['required'] = true;
              $input['is_sub']   = true; // 住所の中の小さい欄にする
              include __DIR__ . '/includes/parts/form-input.php';
          }
          ?>
        </div>
      </fieldset>

      <?php
      // チェックイン日・チェックアウト日
      foreach (['check_in', 'check_out'] as $name) {
          $input = [
              'name'         => $name,
              'label'        => $contact_labels[$name],
              'type'         => 'date',
              'autocomplete' => 'off',
              'required'     => true,
          ];
          include __DIR__ . '/includes/parts/form-input.php';
      }

      // 宿泊プラン・大人の人数・お子様の人数
      foreach ([
          ['name' => 'plan',     'options' => $plan_options],
          ['name' => 'adults',   'options' => $adult_options],
          ['name' => 'children', 'options' => $child_options, 'note' => '(12歳未満)'],
      ] as $select) {
          $select['label']    = $contact_labels[$select['name']];
          $select['required'] = true;
          include __DIR__ . '/includes/parts/form-select.php';
      }
      ?>

      <!-- 特別リクエスト（必須ではない。1つだけなので、部品にせずここに書く） -->
      <div class="form__row">
        <label class="form__label" for="request"><?php echo h($contact_labels['request']); ?></label>
        <div class="form__field">
          <?php // textarea のタグと値の間に改行を入れると、値に空白が混ざるので、1行で書く ?>
          <textarea class="form__textarea" id="request" name="request" autocomplete="off"<?php echo isset($errors['request']) ? ' aria-invalid="true" aria-describedby="request-error"' : ''; ?>><?php echo h($values['request']); ?></textarea>
          <?php if (isset($errors['request'])) : ?>
            <p class="form__error" id="request-error"><?php echo h($errors['request']); ?></p>
          <?php endif; ?>
        </div>
      </div>

    </div>

    <hr class="contact__line">

    <p class="contact__note">予約を確認するため、お客様の連絡先情報をご提供いただきます。ご予約に関する詳細情報や特別なリクエストがございましたら、お知らせください。心よりお待ちしております。</p>

    <button class="round-button" type="submit">送信する</button>
  </form>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
