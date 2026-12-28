<?php
// ==============================
// ご予約の確認のページ
//
// 流れ
// 1. contact.php の「送信する」で、値が POST で届く
// 2. 値をチェックして、セッションに入れる
//    ・まちがいがあるとき：contact.php へ戻す
//    ・まちがいがないとき：この confirm.php を GET で開き直す（読み込み直しても、再送信が出ない）
// 3. GET で開いたときに、確認の画面を出す
// ==============================

// 項目名（$contact_labels）・選ぶ欄の中身・チェックの関数を読み込む
require_once __DIR__ . '/includes/contact-data.php';
require_once __DIR__ . '/includes/contact-check.php';
start_contact_session();

// チェックで使う、選ぶ欄の中身
$select_options = [
    'plan'     => $plan_options,
    'adults'   => $adult_options,
    'children' => $child_options,
];

// ---- 1. contact.php から届いたとき（POST） ----

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // トークンが合わないときは、値を受け取らずに、入力の画面へ戻す
    if (!is_valid_csrf_token()) {
        header('Location: contact.php', true, 303);
        exit; // ここで終わりにする（書き忘れると、下の処理も動いてしまう）
    }

    // 値を整えてチェックし、どちらもセッションに入れる
    $values = clean_contact_values($_POST, $contact_labels);
    $errors = check_contact_values($values, $select_options);

    $_SESSION['contact_values'] = $values;
    $_SESSION['contact_errors'] = $errors;

    // まちがいがあれば入力の画面へ、なければ確認の画面へ移す（303：次は GET で開く、という意味）
    header('Location: ' . ($errors ? 'contact.php' : 'confirm.php'), true, 303);
    exit;
}

// ---- 2. 確認の画面を開いたとき（GET） ----

$values = $_SESSION['contact_values'] ?? null;

// 値がないとき（直接開いたときなど）と、まちがいが残っているときは、入力の画面へ移す
if ($values === null || check_contact_values($values, $select_options)) {
    header('Location: contact.php', true, 303);
    exit;
}

// ---- 3. 画面に出す形にする ----

// 項目名 => 出す文字（1行ずつ、配列に入れる）
$confirm_rows = [
    $contact_labels['full_name'] => [$values['full_name']],
    $contact_labels['email']     => [$values['email']],
    $contact_labels['tel']       => [$values['tel']],
    'ご住所' => [
        '〒' . $values['postal_code'], // Figma にない行（仮）
        $values['prefecture'],
        $values['city'],
        $values['address_line'],
    ],
    // 2027-01-31 の「-」を「/」に変えて、2027/01/31 にする
    $contact_labels['check_in']  => [str_replace('-', '/', $values['check_in'])],
    $contact_labels['check_out'] => [str_replace('-', '/', $values['check_out'])],
    // 送られた値（deluxe など）を、画面の文字（デラックスルームなど）に変える
    $contact_labels['plan']      => [$plan_options[$values['plan']]],
    $contact_labels['adults']    => [$adult_options[$values['adults']]],
    $contact_labels['children']  => [$child_options[$values['children']]],
    // 空のときは「なし」（仮）。explode() は、改行で区切って配列にする
    $contact_labels['request']   => $values['request'] === '' ? ['なし'] : explode("\n", $values['request']),
];

// ページのタイトルと説明文（header.php で使う）
$page_title       = 'ご予約の確認';
$page_description = '楽園雅苑のご予約の内容を確認するページです。'; // （仮）

include __DIR__ . '/includes/header.php';

// パンくず：トップ ＞ ご予約 ＞ 予約内容の確認
$breadcrumbs = [
    ['label' => 'トップ',         'url' => 'index.php'],
    ['label' => 'ご予約',         'url' => 'contact.php'],
    ['label' => '予約内容の確認', 'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<div class="confirm">

  <!-- ページの見出し（共通の部品） -->
  <h1 class="page-title">ご予約の確認</h1>

  <!-- 入力した内容 -->
  <dl class="confirm__list">
    <?php foreach ($confirm_rows as $label => $lines) : ?>
      <div class="confirm__row">
        <dt class="confirm__name"><?php echo h($label); ?></dt>
        <?php // 1行ずつ h() を通してから、改行のタグでつなげる ?>
        <dd class="confirm__value"><?php echo implode('<br>', array_map('h', $lines)); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>

  <p class="confirm__note">上記の内容で送信いたします</p>

  <!-- 送る値はセッションに入っているので、フォームにはトークンだけを入れる -->
  <form action="thanks.php" method="post">
    <input type="hidden" name="csrf_token" value="<?php echo h(get_csrf_token()); ?>">
    <button class="round-button" type="submit">送信する</button>
  </form>

  <!-- 直したいときに、入力の画面へ戻る（値は残る）。Figma にないリンク（仮） -->
  <a class="confirm__back" href="contact.php">入力画面に戻る</a>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
