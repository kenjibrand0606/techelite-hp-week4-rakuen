<?php
// ==============================
// ご予約のフォームのデータ（contact.php・confirm.php・thanks.php で使う）
//
// 使い方：
//   require_once __DIR__ . '/includes/contact-data.php';
//
// 項目の名前や、選ぶ欄の中身を直すときは、ここだけ直す
// ==============================

// お部屋のデータ（$rooms）を読み込む。宿泊プランの選ぶ欄で使う
require_once __DIR__ . '/rooms-data.php';

// ---- 1. 項目の一覧 ----
// 左：欄の name と id（半角英字） ／ 右：画面に出す項目名
// ※ お名前を name にしないのは、WordPress では name が特別な意味で使われるため
$contact_labels = [
    'full_name'    => 'お名前',
    'email'        => 'メールアドレス',
    'tel'          => '電話番号',
    'postal_code'  => '郵便番号',
    'prefecture'   => '都道府県',
    'city'         => '市区町村',
    'address_line' => '町域・番地・建物名',
    'check_in'     => 'チェックイン日',
    'check_out'    => 'チェックアウト日',
    'plan'         => 'ご希望の宿泊プラン',
    'adults'       => '大人の人数',
    'children'     => 'お子様の人数',
    'request'      => '特別リクエスト',
];

// ---- 2. 選ぶ欄の中身 ----
// 左：送る値 ／ 右：画面に出す文字

// 宿泊プラン：TOP のプランと同じ3つ（例：'standard' => 'スタンダードルーム'）
$plan_options = array_column($rooms, 'name', 'id');

// 大人の人数（仮）
$adult_options = [
    1 => '1名',
    2 => '2名',
    3 => '3名',
    4 => '4名',
    5 => '5名',
    6 => '6名',
];

// お子様の人数（12歳未満）（仮）
$child_options = [
    0 => '0名',
    1 => '1名',
    2 => '2名',
    3 => '3名',
    4 => '4名',
    5 => '5名',
];

// ---- 3. 選ぶ欄のまとめ ----
// 選択肢にある値かどうかを、check_contact_values() で確かめるときに使う（confirm.php と thanks.php）
$select_options = [
    'plan'     => $plan_options,
    'adults'   => $adult_options,
    'children' => $child_options,
];
