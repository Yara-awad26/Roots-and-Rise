<?php
// Add / edit a child. Owner: Member 1.
// ?id=2 edits child 2; no id adds a new child.
// ?pregnancy=ID&birth_date=YYYY-MM-DD comes from the mother's "تمت الولادة" button:
// the birth date she typed there is already filled in here.
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';

$user_id = (int) $current_user['id'];
$vaccines = vaccines_all();

$edit_id  = (int) get_str('id');
$existing = $edit_id ? child_find($edit_id, $user_id) : null;
if ($edit_id && !$existing) {
    redirect('dashboard.php');
}

// The pregnancy this baby comes from (only for a new child, only if it is active and hers)
$pregnancy = null;
$preg_id = (int) (is_post() ? post_str('pregnancy_id') : get_str('pregnancy'));
if (!$existing && $preg_id) {
    $found = pregnancy_find($preg_id, $user_id);
    $pregnancy = ($found && $found['status'] === 'active') ? $found : null;
}

$values = [
    'name'       => $existing['name'] ?? '',
    'birth_date' => $existing['birth_date'] ?? '',
    'blood_type' => $existing['blood_type'] ?? '',
];
if ($pregnancy && !is_post() && is_valid_date(get_str('birth_date')) && birth_date_error(get_str('birth_date')) === '') {
    $values['birth_date'] = get_str('birth_date');
}
$record = $existing ? vaccine_record((int) $existing['id']) : [];
$errors = [];
$vaccine_errors = [];

if (is_post()) {
    csrf_check();
    $values['name'] = post_str('name');
    $values['birth_date'] = post_str('birth_date');
    $values['blood_type'] = post_str('blood_type');

    if ($values['name'] === '' || mb_strlen($values['name']) > 60) {
        $errors['name'] = 'اكتبي اسم الطفل (حتى 60 حرفًا).';
    }
    if (!is_valid_date($values['birth_date']) || $values['birth_date'] > today_iso()) {
        $errors['birth_date'] = 'اختاري تاريخ ميلاد صحيحًا (لا يكون في المستقبل).';
    }
    if ($values['blood_type'] !== '' && !in_array($values['blood_type'], BLOOD_TYPES, true)) {
        $errors['blood_type'] = 'اختاري فصيلة دم من القائمة.';
    }

    // Every ticked vaccine needs a real date between the birth date and today
    [$new_record, $vaccine_errors] = vaccine_parse_post(isset($errors['birth_date']) ? '0000-01-01' : $values['birth_date'], true);
    $record = [];
    foreach ((array) ($_POST['vaccine'] ?? []) as $vid) {
        $record[(int) $vid] = post_str('date_' . (int) $vid);
    }

    if (!$errors && !$vaccine_errors) {
        $blood = $values['blood_type'] === '' ? null : $values['blood_type'];
        if ($existing) {
            $child_id = (int) $existing['id'];
            child_update($child_id, $user_id, $values['name'], $values['birth_date'], $blood);
        } else {
            $child_id = child_create($user_id, $values['name'], $values['birth_date'], $blood);
            if ($pregnancy) {
                pregnancy_mark_born((int) $pregnancy['id'], $user_id, $values['birth_date'], $child_id);
            }
        }
        vaccine_record_save($child_id, $new_record);
        flash_set($existing ? 'تم حفظ التعديلات.' : 'تمت إضافة ' . $values['name'] . '.');
        redirect('child.php?id=' . $child_id);
    }
}

// The vaccine groups the form lists (the JS hides the groups that are older than the child)
$groups = [];
foreach ($vaccines as $v) {
    $groups[(int) $v['age_months']]['label'] = $v['age_label'];
    $groups[(int) $v['age_months']]['items'][] = $v;
}
$max_months = max(array_column($vaccines, 'track_until_months'));
$months_now = is_valid_date($values['birth_date']) ? age_in_months($values['birth_date']) : null;

$page_title   = 'بيانات الطفل';
$page_css     = ['tracker.css', 'dashboard.css'];
$page_scripts = ['child-form.js'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container container--narrow section stack">

    <nav class="breadcrumb" aria-label="مسار الصفحة">
      <ol class="breadcrumb__list">
        <li><a href="dashboard.php">الرئيسية</a></li>
        <li aria-current="page"><?= $existing ? 'تعديل' : 'إضافة طفل' ?></li>
      </ol>
    </nav>

    <header class="page-header">
      <h1><?= $existing ? 'تعديل بيانات ' . e($existing['name']) : 'إضافة طفل' ?></h1>
      <p class="lead">نطلب الاسم وتاريخ الميلاد وفصيلة الدم، ويمكنك تسجيل التطعيمات التي حصل عليها الطفل.</p>
    </header>

    <?php if ($pregnancy): ?>
      <div class="alert alert--info" role="note">مبارك! تاريخ الولادة الذي أدخلتِه في قسم «صحتك» وُضع تلقائيًا في خانة تاريخ الميلاد. أكملي بيانات طفلك واحفظي.</div>
    <?php endif; ?>

    <form class="stack" action="child-form.php<?= $existing ? '?id=' . (int) $existing['id'] : '' ?>" method="post" novalidate>
      <?= csrf_field() ?>
      <?php if ($pregnancy): ?><input type="hidden" name="pregnancy_id" value="<?= (int) $pregnancy['id'] ?>"><?php endif; ?>

      <div class="form-group">
        <label class="form-label form-label--required" for="child-name">اسم الطفل (أو لقبه)</label>
        <input class="<?= input_class($errors['name'] ?? null) ?>" id="child-name" name="name" type="text" maxlength="60" value="<?= e($values['name']) ?>" aria-describedby="child-name-hint<?= isset($errors['name']) ? ' child-name-error' : '' ?>" required>
        <p class="form-hint" id="child-name-hint">يمكنك كتابة اسم مختصر أو لقب.</p>
        <?= field_error('child-name', $errors['name'] ?? null) ?>
      </div>

      <div class="form-group">
        <label class="form-label form-label--required" for="child-birth">تاريخ الميلاد</label>
        <input class="<?= input_class($errors['birth_date'] ?? null) ?>" id="child-birth" name="birth_date" type="date" max="<?= e(today_iso()) ?>" value="<?= e($values['birth_date']) ?>"<?= error_attrs('child-birth', $errors['birth_date'] ?? null) ?> required>
        <?= field_error('child-birth', $errors['birth_date'] ?? null) ?>
      </div>

      <div class="form-group">
        <label class="form-label" for="child-blood">فصيلة الدم</label>
        <select class="form-select" id="child-blood" name="blood_type">
          <option value="">غير معروفة</option>
          <?php foreach (BLOOD_TYPES as $type): ?>
            <option<?= $values['blood_type'] === $type ? ' selected' : '' ?>><?= e($type) ?></option>
          <?php endforeach; ?>
        </select>
        <?= field_error('child-blood', $errors['blood_type'] ?? null) ?>
      </div>

      <!-- The fieldset adapts to the child's age (child-form.js): groups of vaccines that are
           older than the child are hidden, and the whole list is hidden for older children. -->
      <fieldset class="form-fieldset" id="vaccine-fieldset" data-max-months="<?= (int) $max_months ?>"<?= $months_now !== null && $months_now >= $max_months ? ' hidden' : '' ?>>
        <legend class="form-legend">التطعيمات التي حصل عليها الطفل (اختياري)</legend>
        <p class="form-hint">حدّدي كل تطعيم حصل عليه الطفل بالفعل وأدخلي تاريخه. لن تُضاف أي تطعيمات تلقائيًا، ويمكنك التعديل لاحقًا. تظهر هنا التطعيمات المناسبة لعمر الطفل فقط.</p>
        <div class="stack">
          <?php foreach ($groups as $age => $group):
              $open = false;
              foreach ($group['items'] as $v) { if (array_key_exists((int) $v['id'], $record)) { $open = true; } }
          ?>
            <details class="vaccine-details" data-age-months="<?= (int) $age ?>"<?= $open ? ' open' : '' ?><?= $months_now !== null && $age > $months_now ? ' hidden' : '' ?>>
              <summary class="vaccine-details__summary"><?= e($group['label']) ?></summary>
              <div class="stack vaccine-details__body">
                <?php foreach ($group['items'] as $v):
                    $vid = (int) $v['id'];
                    $given = array_key_exists($vid, $record);
                    $verr = $vaccine_errors[$vid] ?? null;
                ?>
                  <div class="vaccine">
                    <input class="vaccine__check" type="checkbox" id="fv-<?= $vid ?>" name="vaccine[]" value="<?= $vid ?>"<?= $given ? ' checked' : '' ?>>
                    <div>
                      <label class="vaccine__name" for="fv-<?= $vid ?>"><?= e($v['name']) ?></label>
                      <div class="vaccine__date">
                        <label class="vaccine__date-label" for="fv-<?= $vid ?>-date">تاريخ التطعيم</label>
                        <input class="<?= input_class($verr) ?> vaccine__date-input" id="fv-<?= $vid ?>-date" name="date_<?= $vid ?>" type="date" max="<?= e(today_iso()) ?>" value="<?= e($record[$vid] ?? '') ?>"<?= error_attrs('fv-' . $vid . '-date', $verr) ?>>
                        <?= field_error('fv-' . $vid . '-date', $verr) ?>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </details>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <div class="cluster">
        <button class="btn btn--primary" type="submit">حفظ</button>
        <a class="btn btn--outline" href="<?= $existing ? 'child.php?id=' . (int) $existing['id'] : 'dashboard.php' ?>">إلغاء</a>
      </div>
    </form>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
