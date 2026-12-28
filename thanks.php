<?php
// ==============================
// ご予約の送信完了のページ
//
// 流れ
// 1. confirm.php の「送信する」で、POST で届く（入力した値は、セッションに入っている）
// 2. トークンと値を確かめて、予約を受け付ける
// 3. セッションを片付けて、この thanks.php を GET で開き直す（読み込み直しても、再送信が出ない）
// 4. GET で開いたときに、完了の画面を出す
// ==============================

// 選ぶ欄の中身（$select_options）・チェックの関数を読み込む
require_once __DIR__ . '/includes/contact-data.php';
require_once __DIR__ . '/includes/contact-check.php';
start_contact_session();

// 「完了した」という印（送信が終わると付き、contact.php を開くと消える）
$is_done = !empty($_SESSION['contact_done']);

// ---- 1. confirm.php から届いたとき（POST） ----

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // もう完了しているとき（「送信する」を続けて2回押したときなど）は、受け付けずに完了の画面へ移す
    if ($is_done) {
        header('Location: thanks.php', true, 303);
        exit;
    }

    // トークンが合わないときは、入力の画面へ戻す
    if (!is_valid_csrf_token()) {
        $_SESSION['contact_retry'] = true; // 「もう一度入力してください」と出すための印
        header('Location: contact.php', true, 303);
        exit;
    }

    // 値がないときは、入力の画面へ戻す
    $values = $_SESSION['contact_values'] ?? null;
    if ($values === null) {
        header('Location: contact.php', true, 303);
        exit;
    }

    // 値にまちがいがあるときも戻す（確認の画面を開いたまま日付が変わり、チェックイン日が過ぎたときなど）
    $errors = check_contact_values($values, $select_options);
    if ($errors) {
        $_SESSION['contact_errors'] = $errors;
        header('Location: contact.php', true, 303);
        exit;
    }

    // ★ メールを送るときは、ここに書く（（仮）今は送らない。予約の内容は、どこにも残らない）
    // ・宿への「予約が入りました」のメールと、お客様への「ご予約確認メール」
    // ・$values に、入力した値が入っている（例：$values['email']）
    // ・finish_contact() で値が消えるので、必ずその前に書く

    // セッションを片付けて、完了の画面を GET で開き直す
    finish_contact();
    header('Location: thanks.php', true, 303);
    exit;
}

// ---- 2. 完了の画面を開いたとき（GET） ----

// 送信していないとき（直接開いたときなど）は、入力の画面へ移す
if (!$is_done) {
    header('Location: contact.php', true, 303);
    exit;
}

// ページのタイトルと説明文（header.php で使う）
$page_title       = '予約が完了しました';
$page_description = '楽園雅苑のご予約の送信が完了したことをお知らせするページです。'; // （仮）

include __DIR__ . '/includes/header.php';

// パンくず：トップ ＞ ご予約 ＞ 予約内容の確認 ＞ 予約完了
$breadcrumbs = [
    ['label' => 'トップ',         'url' => 'index.php'],
    ['label' => 'ご予約',         'url' => 'contact.php'],
    ['label' => '予約内容の確認', 'url' => ''], // 送信のあとは開けないので、リンクにしない
    ['label' => '予約完了',       'url' => ''], // 最後（今のページ）は空にする
];
include __DIR__ . '/includes/breadcrumb.php';
?>

<div class="thanks">

  <!-- ページの見出し（共通の部品） -->
  <h1 class="page-title">予約が完了しました</h1>

  <!-- class="thanks__br" の改行は、PC だけで効く（スマホでは消して、文をつなげる） -->
  <p class="thanks__text">「楽園雅苑 - 桜庭温泉の隠れ家 -」へのご予約、誠にありがとうございます。<br class="thanks__br">お客様の予約が正常に受け付けられました。</p>

  <p class="thanks__text">ご注意事項:<br>ご予約に関する特別なリクエストや変更がある場合、お手続きの前に当宿のスタッフがご連絡いたします。<br>予約内容の変更やキャンセルについては、ご予約確認メールに記載の手順に従ってご連絡いただけます。</p>

  <p class="thanks__text">「楽園雅苑」でのご滞在が、素晴らしい思い出とくつろぎに満ちたひとときとなることを心より願っております。<br class="thanks__br">何かご質問やご要望がある場合は、いつでもご連絡いただけます。<br>お客様にお会いできることを楽しみにしております。</p>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
