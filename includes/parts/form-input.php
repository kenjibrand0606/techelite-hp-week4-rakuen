<?php
// ==============================
// フォームの入力欄1行分の部品（項目名・欄・エラーの文のセット）
//
// 使い方：$input に欄の設定を入れてから読み込む
//   $input = [
//       'name'         => 'email',          // 欄の name と id（同じものを使う）
//       'label'        => 'メールアドレス', // 項目名
//       'type'         => 'email',          // 欄の種類（text・email・tel・date）
//       'autocomplete' => 'email',          // ブラウザの自動入力の種類
//       'required'     => true,             // 必須なら true
//   ];
//   include __DIR__ . '/includes/parts/form-input.php';
//
// 必要なときだけ足す設定
//   'inputmode' => 'numeric' : スマホで数字のキーボードを出す
//   'is_sub'    => true      : 住所の中の小さい欄にする（「＊」は、まとめる見出しに付けるので出さない）
//
// 先に用意しておくもの
//   $values : 欄に入れておく値（例：$values['email']）。なければ空の欄になる
//   $errors : エラーの文（例：$errors['email']）。なければエラーは出ない
//
// エラーの文を出す場所
//   空の欄              : 欄の中に出す（placeholder を使う。文字を入れると消える）
//   値がある欄・日付の欄 : 欄の下に出す
//
// ※ h() を使うので、必ず header.php のあとに読み込む
// ※ 何回も読み込む部品なので、include_once ではなく include を使う
// ==============================

$input_value = $values[$input['name']] ?? '';
$input_error = $errors[$input['name']] ?? '';
$error_id    = $input['name'] . '-error'; // エラーの文の id（例：email-error）
$is_sub      = !empty($input['is_sub']);
$is_date     = $input['type'] === 'date';
$is_required = !empty($input['required']);
$show_mark   = $is_required && !$is_sub; // 「＊」を出すかどうか

// エラーの文を、欄の中に出すかどうか（日付の欄は placeholder が使えないので、いつも下に出す）
$is_error_inside = $input_error !== '' && $input_value === '' && !$is_date;
?>
<div class="form__row<?php echo $is_sub ? ' form__row--sub' : ''; ?>">
  <label class="form__label" for="<?php echo h($input['name']); ?>">
    <?php echo h($input['label']); ?><?php if ($show_mark) : ?><span class="form__required" aria-hidden="true">＊</span><?php endif; ?>

    <?php if ($is_required) : // 「＊」の代わりに、読み上げソフトに伝える文字 ?>
      <span class="visually-hidden">（必須）</span>
    <?php endif; ?>
  </label>
  <div class="form__field">
    <div class="form__control<?php echo $is_date ? ' form__control--date' : ''; ?>">
      <input
        class="form__input"
        type="<?php echo h($input['type']); ?>"
        id="<?php echo h($input['name']); ?>"
        name="<?php echo h($input['name']); ?>"
        value="<?php echo h($input_value); ?>"
        autocomplete="<?php echo h($input['autocomplete']); ?>"
        <?php if (!empty($input['inputmode'])) : ?>inputmode="<?php echo h($input['inputmode']); ?>"<?php endif; ?>

        <?php if ($is_error_inside) : ?>placeholder="<?php echo h($input_error); ?>"<?php endif; ?>

        <?php if ($input_error !== '') : // エラーがあることと、その文の場所を、読み上げソフトに伝える ?>aria-invalid="true" aria-describedby="<?php echo h($error_id); ?>"<?php endif; ?>

      >
    </div>
    <?php if ($input_error !== '') : // 欄の中に出すときも、読み上げソフトのために、同じ文を見えない文字で置く ?>
      <p class="form__error<?php echo $is_error_inside ? ' visually-hidden' : ''; ?>" id="<?php echo h($error_id); ?>"><?php echo h($input_error); ?></p>
    <?php endif; ?>
  </div>
</div>
