<?php
// ==============================
// ご予約のフォームのチェックに使う関数（contact.php・confirm.php・thanks.php で使う）
//
// 使い方：
//   require_once __DIR__ . '/includes/contact-check.php';
//
// 1. start_contact_session()   ：セッションを始める
// 2. get_csrf_token()          ：トークン（合い言葉）を作る
// 3. is_valid_csrf_token()     ：送られてきたトークンが合っているか確かめる
// 4. clean_contact_values()    ：送られてきた値を整える
// 5. check_contact_values()    ：値をチェックして、エラーの文を返す
// 6. finish_contact()          ：送信が終わったあと、セッションを片付ける
//
// セッション：サーバーが、見ている人ごとに値を預かる場所。$_SESSION に入れると、次の画面でも使える
// ==============================

/**
 * 1. セッションを始める
 * 画面に何かを出す前（header.php より前）に呼ぶ
 */
function start_contact_session()
{
    session_start([
        'use_strict_mode' => true,                      // サーバーが作っていない番号を受け付けない
        'cookie_httponly' => true,                      // JavaScript から番号を読めないようにする
        'cookie_samesite' => 'Lax',                     // ほかのサイトからの送信に、番号を付けない
        'cookie_secure'   => !empty($_SERVER['HTTPS']), // https のときは、https だけで番号を送る
    ]);
}

/**
 * 2. CSRF 対策のトークンを返す（まだなければ作って、セッションに入れる）
 * CSRF：ほかのサイトが、見ている人になりすまして勝手に送信すること
 * 使い方：<input type="hidden" name="csrf_token" value="<?php echo h(get_csrf_token()); ?>">
 */
function get_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // だれにも当てられない、64文字の文字列
    }

    return $_SESSION['csrf_token'];
}

/**
 * 3. 送られてきたトークンが、セッションのものと同じなら true を返す
 */
function is_valid_csrf_token()
{
    $posted_token = $_POST['csrf_token'] ?? '';

    // 文字でないとき、セッションにトークンがないときは、合っていないことにする
    if (!is_string($posted_token) || empty($_SESSION['csrf_token'])) {
        return false;
    }

    // hash_equals()：トークンを安全にくらべる関数
    return hash_equals($_SESSION['csrf_token'], $posted_token);
}

/**
 * 4. 送られてきた値を整えて返す
 * $labels は includes/contact-data.php の $contact_labels。一覧にない name の値は、受け取らない
 */
function clean_contact_values($posted, $labels)
{
    // 全角の数字とハイフンを、半角に直すための表
    $to_half = [
        '０' => '0', '１' => '1', '２' => '2', '３' => '3', '４' => '4',
        '５' => '5', '６' => '6', '７' => '7', '８' => '8', '９' => '9',
        '－' => '-', 'ー' => '-', '−' => '-', '‐' => '-', '―' => '-',
    ];

    $values = [];
    foreach (array_keys($labels) as $name) {
        $value = $posted[$name] ?? '';

        // 文字でないもの（name="email[]" のような変わった形）と、こわれた文字は、空にする
        if (!is_string($value) || !preg_match('//u', $value)) {
            $value = '';
        }

        if ($name === 'request') {
            // 特別リクエスト：改行の種類を \n にそろえ、目に見えない特別な文字を消す（改行は残す）
            $value = str_replace(["\r\n", "\r"], "\n", $value);
            $value = preg_replace('/[\x00-\x09\x0B-\x1F\x7F]/u', '', $value);
        } else {
            // 1行の欄：改行や、目に見えない特別な文字を、空白に変える
            $value = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value);
        }

        // 前とうしろの空白を消す（全角の空白も）
        $value = preg_replace('/\A[\s　]+|[\s　]+\z/u', '', $value);

        // 電話番号と郵便番号：全角の数字とハイフンを、半角に直す
        if ($name === 'tel' || $name === 'postal_code') {
            $value = strtr($value, $to_half);
        }

        // 郵便番号：1234567 は 123-4567 の形にそろえる
        if ($name === 'postal_code') {
            $value = preg_replace('/\A([0-9]{3})([0-9]{4})\z/', '$1-$2', $value);
        }

        $values[$name] = $value;
    }

    return $values;
}

/**
 * 日付が「2027-01-31」の形で、本当にある日なら true を返す（2027-02-30 は false）
 */
function is_real_date($date)
{
    return preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $date, $parts) === 1
        && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
}

/**
 * 5. 値をチェックして、エラーの文の一覧を返す（まちがいがなければ、空の配列）
 * $select_options には、選ぶ欄の中身を入れる
 *   例：['plan' => $plan_options, 'adults' => $adult_options, 'children' => $child_options]
 * 返す例：['email' => '＊メールアドレスの形で入力してください']
 */
function check_contact_values($values, $select_options)
{
    $errors = [];

    // ---- 空でないか（特別リクエストのほかは、全部必須） ----
    $input_names  = ['full_name', 'email', 'tel', 'postal_code', 'prefecture', 'city', 'address_line'];
    $choose_names = ['check_in', 'check_out', 'plan', 'adults', 'children'];

    foreach ($input_names as $name) {
        if ($values[$name] === '') {
            $errors[$name] = '＊入力必須です';
        } elseif (!preg_match('/\A.{0,100}\z/us', $values[$name])) {
            $errors[$name] = '＊100文字までで入力してください'; // （仮）
        }
    }
    foreach ($choose_names as $name) {
        if ($values[$name] === '') {
            $errors[$name] = '＊選択してください'; // （仮）
        }
    }
    if (!preg_match('/\A.{0,1000}\z/us', $values['request'])) {
        $errors['request'] = '＊1000文字までで入力してください'; // （仮）
    }

    // ここから下は、まだエラーがない欄だけを調べる（1つの欄に出すエラーは、1つだけにする）

    // ---- メールアドレスの形 ----
    if (!isset($errors['email']) && filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = '＊メールアドレスの形で入力してください'; // （仮）
    }

    // ---- 電話番号：数字とハイフンだけで、数字が10〜11けた ----
    if (!isset($errors['tel'])) {
        $tel_digits = str_replace('-', '', $values['tel']);
        if (!preg_match('/\A[0-9]{10,11}\z/', $tel_digits)) {
            $errors['tel'] = '＊10〜11けたの数字で入力してください'; // （仮）
        }
    }

    // ---- 郵便番号：数字7けた（clean_contact_values() で 123-4567 の形になっている） ----
    if (!isset($errors['postal_code']) && !preg_match('/\A[0-9]{3}-[0-9]{4}\z/', $values['postal_code'])) {
        $errors['postal_code'] = '＊7けたの数字で入力してください'; // （仮）
    }

    // ---- 日付 ----
    // 今日の日付（日本の時間）。「2027-01-31」の形なら、文字のまま、どちらが先かをくらべられる
    $today = (new DateTime('now', new DateTimeZone('Asia/Tokyo')))->format('Y-m-d');

    if (!isset($errors['check_in'])) {
        if (!is_real_date($values['check_in'])) {
            $errors['check_in'] = '＊正しい日付を選択してください'; // （仮）
        } elseif ($values['check_in'] < $today) {
            $errors['check_in'] = '＊今日からあとの日付を選択してください'; // （仮）
        }
    }

    if (!isset($errors['check_out'])) {
        if (!is_real_date($values['check_out'])) {
            $errors['check_out'] = '＊正しい日付を選択してください'; // （仮）
        } elseif (is_real_date($values['check_in']) && $values['check_out'] <= $values['check_in']) {
            $errors['check_out'] = '＊チェックイン日よりあとの日付を選択してください'; // （仮）
        }
    }

    // ---- 選ぶ欄：選択肢にある値か ----
    foreach ($select_options as $name => $options) {
        if (!isset($errors[$name]) && !isset($options[$values[$name]])) {
            $errors[$name] = '＊選択してください'; // （仮）
        }
    }

    return $errors;
}

/**
 * 6. 送信が終わったあと、セッションを片付ける（thanks.php で使う）
 * ・入力した値・エラー・トークンを消す（同じ予約が2回送られないようにする。名前や住所も残さない）
 * ・「完了した」という印だけを残す（完了の画面を、読み込み直しても出せるようにする）
 * ※ 印は、次に contact.php を開いたときに消す
 */
function finish_contact()
{
    unset(
        $_SESSION['contact_values'],
        $_SESSION['contact_errors'],
        $_SESSION['csrf_token']
    );

    $_SESSION['contact_done'] = true;
}
