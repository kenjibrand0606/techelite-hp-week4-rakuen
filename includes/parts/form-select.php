<?php
// ==============================
// フォームの選ぶ欄1行分の部品（項目名・選ぶ欄・エラーの文のセット）
//
// 使い方：$select に欄の設定を入れてから読み込む
//   $select = [
//       'name'     => 'children',     // 欄の name と id（同じものを使う）
//       'label'    => 'お子様の人数', // 項目名
//       'options'  => $child_options, // 選ぶ欄の中身（送る値 => 画面に出す文字）
//       'required' => true,           // 必須なら true
//       'note'     => '(12歳未満)',   // 項目名に付ける小さい文字。必要なときだけ足す
//   ];
//   include __DIR__ . '/includes/parts/form-select.php';
//
// 先に用意しておくもの
//   $values : 選んでおく値（例：$values['children']）。なければ「選択してください」になる
//   $errors : エラーの文（例：$errors['children']）。なければエラーは出ない
//
// ※ 入力欄の部品は includes/parts/form-input.php
// ※ h() を使うので、必ず header.php のあとに読み込む
// ※ 何回も読み込む部品なので、include_once ではなく include を使う
// ==============================

$select_value = $values[$select['name']] ?? '';
$select_error = $errors[$select['name']] ?? '';
$error_id     = $select['name'] . '-error'; // エラーの文の id（例：children-error）
$is_required  = !empty($select['required']);
?>
<div class="form__row">
  <label class="form__label" for="<?php echo h($select['name']); ?>">
    <?php echo h($select['label']); ?><?php if ($is_required) : ?><span class="form__required" aria-hidden="true">＊</span><?php endif; ?>

    <?php if (!empty($select['note'])) : ?>
      <span class="form__label-note"><?php echo h($select['note']); ?></span>
    <?php endif; ?>
    <?php if ($is_required) : // 「＊」の代わりに、読み上げソフトに伝える文字 ?>
      <span class="visually-hidden">（必須）</span>
    <?php endif; ?>
  </label>
  <div class="form__field">
    <div class="form__control form__control--select">
      <select
        class="form__select"
        id="<?php echo h($select['name']); ?>"
        name="<?php echo h($select['name']); ?>"
        autocomplete="off"
        <?php if ($select_error !== '') : // エラーがあることと、その文の場所を、読み上げソフトに伝える ?>aria-invalid="true" aria-describedby="<?php echo h($error_id); ?>"<?php endif; ?>

      >
        <option value="">選択してください</option>
        <?php foreach ($select['options'] as $option_value => $option_text) : ?>
          <?php // (string)：数字の 1 と文字の '1' を、同じものとしてくらべるため、文字にそろえる ?>
          <option value="<?php echo h($option_value); ?>"<?php echo (string) $option_value === (string) $select_value ? ' selected' : ''; ?>><?php echo h($option_text); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php if ($select_error !== '') : ?>
      <p class="form__error" id="<?php echo h($error_id); ?>"><?php echo h($select_error); ?></p>
    <?php endif; ?>
  </div>
</div>
