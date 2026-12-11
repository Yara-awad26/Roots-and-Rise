<?php
// Medical report the parent prepares and prints. Owner: Member 3.
// It is NOT an official medical record, and the page says so.
// It includes a "notes and questions for the doctor" field.
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';

$user_id = (int) $current_user['id'];
$errors = [];
$illness = ['date' => '', 'text' => ''];
$posted = null;

if (is_post()) {
    csrf_check();
    $child = child_find((int) post_str('child_id'), $user_id);
    if (!$child) {
        redirect('dashboard.php');
    }
    $child_id = (int) $child['id'];
    $back = 'medical-report.php?child=' . $child_id;

    // The delete buttons of the illness list are inside the form: name="delete_illness" value="<id>"
    if (post_str('delete_illness') !== '') {
        illness_delete((int) post_str('delete_illness'), $child_id);
        flash_set('تم حذف السجل.');
        redirect($back);
    }

    $posted = [
        'allergies'   => post_str('allergies'),
        'chronic'     => post_str('chronic'),
        'medications' => post_str('medications'),
        'notes'       => post_str('notes'),
    ];
    foreach (['allergies' => 300, 'chronic' => 300, 'medications' => 300, 'notes' => 500] as $field => $max) {
        if (mb_strlen($posted[$field]) > $max) {
            $errors[$field] = 'النص أطول من المسموح (' . $max . ' حرفًا).';
        }
    }
    $illness = ['date' => post_str('illness_date'), 'text' => post_str('illness_text')];
    if ($illness['text'] !== '') {
        if (mb_strlen($illness['text']) > 150) {
            $errors['illness_text'] = 'النص أطول من المسموح (150 حرفًا).';
        }
        if ($illness['date'] !== '' && (!is_valid_date($illness['date']) || $illness['date'] > today_iso())) {
            $errors['illness_date'] = 'اختاري تاريخًا صحيحًا (لا يكون في المستقبل).';
        }
    } elseif ($illness['date'] !== '') {
        $errors['illness_text'] = 'اكتبي ما الذي حدث في هذا التاريخ.';
    }

    if (!$errors) {
        report_save($child_id, $posted['allergies'], $posted['chronic'], $posted['medications'], $posted['notes']);
        if ($illness['text'] !== '') {
            illness_add($child_id, $illness['date'], $illness['text']);
        }
        flash_set('تم حفظ التقرير.');
        redirect($back);
    }
    $children = children_for_user($user_id);
} else {
    $children = children_for_user($user_id);
    $child = child_selected($children);
}

$report = $child ? report_get((int) $child['id']) : null;
$form = $posted ?? $report;   // after a failed save the form keeps what was typed

// Data of the printed sheet (always the saved values)
if ($child) {
    $months = age_in_months($child['birth_date']);
    $illnesses = illness_list((int) $child['id']);
    $vrows = vaccine_rows($child);
    $v_done = count(array_filter($vrows, fn($r) => $r['kind'] === 'done'));
    $v_schedule = vaccine_schedule_applies($months);
    $v_total = count($vrows);
    $v_dates = array_filter(array_column(array_filter($vrows, fn($r) => $r['kind'] === 'done'), 'date'));
    $v_last = $v_dates ? max($v_dates) : null;
    $growth = growth_latest((int) $child['id']);
    $show_head = growth_shows_head($child);
}

$page_title = 'التقرير الطبي';
$page_css   = ['report.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section stack">

    <header class="page-header no-print">
      <h1>التقرير الطبي</h1>
      <p class="lead">جهّزي ملخصًا عن التاريخ الصحي لطفلك، وما تودّين سؤال الطبيب عنه، واطبعيه لعرضه على الطبيب.</p>
    </header>

    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <?php if (!$child): ?>
      <div class="empty-state">
        <p class="empty-state__title">لا يوجد أطفال بعد</p>
        <p class="empty-state__text">أضيفي طفلك لتجهّزي تقريره.</p>
        <a class="btn btn--primary" href="child-form.php">إضافة طفل</a>
      </div>
    <?php else: ?>
      <?php include __DIR__ . '/../includes/child-picker.php'; ?>

      <div class="edit-layout">

        <form class="edit-form no-print" action="medical-report.php?child=<?= (int) $child['id'] ?>" method="post" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="child_id" value="<?= (int) $child['id'] ?>">
          <h2>بيانات التقرير</h2>
          <div class="form-group">
            <label class="form-label" for="r-allergies">الحساسية</label>
            <textarea class="<?= input_class($errors['allergies'] ?? null, 'form-textarea') ?>" id="r-allergies" name="allergies" rows="2" maxlength="300" placeholder="مثلًا: حساسية من نوع طعام معيّن"><?= e($form['allergies']) ?></textarea>
            <?= field_error('r-allergies', $errors['allergies'] ?? null) ?>
          </div>
          <div class="form-group">
            <label class="form-label" for="r-chronic">الأمراض المزمنة</label>
            <textarea class="<?= input_class($errors['chronic'] ?? null, 'form-textarea') ?>" id="r-chronic" name="chronic" rows="2" maxlength="300"><?= e($form['chronic']) ?></textarea>
            <?= field_error('r-chronic', $errors['chronic'] ?? null) ?>
          </div>
          <div class="form-group">
            <label class="form-label" for="r-meds">الأدوية التي يتناولها حاليًا (بوصفة طبيب)</label>
            <textarea class="<?= input_class($errors['medications'] ?? null, 'form-textarea') ?>" id="r-meds" name="medications" rows="2" maxlength="300"><?= e($form['medications']) ?></textarea>
            <?= field_error('r-meds', $errors['medications'] ?? null) ?>
          </div>
          <div class="form-group">
            <label class="form-label" for="r-notes">ملاحظات وأسئلة للطبيب</label>
            <textarea class="<?= input_class($errors['notes'] ?? null, 'form-textarea') ?>" id="r-notes" name="notes" rows="4" maxlength="500" placeholder="اكتبي ما لاحظتِه على طفلك وما تودّين سؤال الطبيب عنه"><?= e($form['notes']) ?></textarea>
            <?= field_error('r-notes', $errors['notes'] ?? null) ?>
          </div>

          <fieldset class="form-fieldset">
            <legend class="form-legend">أمراض سابقة أو دخول مستشفى</legend>
            <?php if ($illnesses): ?>
              <ul class="sheet__list">
                <?php foreach ($illnesses as $i): ?>
                  <li>
                    <?= e(($i['illness_date'] ? format_date($i['illness_date']) . ': ' : '') . $i['description']) ?>
                    <button class="btn btn--outline btn--sm" type="submit" name="delete_illness" value="<?= (int) $i['id'] ?>" formnovalidate aria-label="حذف: <?= e($i['description']) ?>">حذف</button>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="r-ill-date">التاريخ</label>
                <input class="<?= input_class($errors['illness_date'] ?? null) ?>" id="r-ill-date" name="illness_date" type="date" max="<?= e(today_iso()) ?>" value="<?= e($illness['date']) ?>"<?= error_attrs('r-ill-date', $errors['illness_date'] ?? null) ?>>
                <?= field_error('r-ill-date', $errors['illness_date'] ?? null) ?>
              </div>
              <div class="form-group">
                <label class="form-label" for="r-ill-text">ما الذي حدث؟ (يُضاف عند الحفظ)</label>
                <input class="<?= input_class($errors['illness_text'] ?? null) ?>" id="r-ill-text" name="illness_text" type="text" maxlength="150" value="<?= e($illness['text']) ?>"<?= error_attrs('r-ill-text', $errors['illness_text'] ?? null) ?>>
                <?= field_error('r-ill-text', $errors['illness_text'] ?? null) ?>
              </div>
            </div>
          </fieldset>

          <button class="btn btn--primary" type="submit">حفظ التقرير</button>
        </form>

        <section class="stack" aria-labelledby="sheet-title">
          <div class="page-actions no-print">
            <button class="btn btn--primary" type="button" data-print>طباعة التقرير</button>
          </div>
          <article class="sheet">
            <h2 class="sheet__title" id="sheet-title">التقرير الطبي: <?= e($child['name']) ?></h2>
            <p class="sheet__note">أعدّه ولي الأمر، وهو ليس سجلًّا طبيًا رسميًا. بتاريخ <?= e(format_date(today_iso())) ?>.</p>

            <section class="sheet__section">
              <h3 class="sheet__heading">بيانات الطفل</h3>
              <dl class="sheet__facts">
                <dt>الاسم</dt><dd><?= e($child['name']) ?></dd>
                <dt>العمر</dt><dd><?= e(format_age($months)) ?></dd>
                <dt>تاريخ الميلاد</dt><dd><?= e(format_date($child['birth_date'])) ?></dd>
                <dt>فصيلة الدم</dt><dd><?= e($child['blood_type'] ?: 'غير مذكور') ?></dd>
              </dl>
            </section>
            <section class="sheet__section"><h3 class="sheet__heading">الحساسية</h3><p><?= e($report['allergies'] ?: 'غير مذكور') ?></p></section>
            <section class="sheet__section"><h3 class="sheet__heading">الأمراض المزمنة</h3><p><?= e($report['chronic'] ?: 'غير مذكور') ?></p></section>
            <section class="sheet__section"><h3 class="sheet__heading">الأدوية الحالية (بوصفة طبيب)</h3><p><?= e($report['medications'] ?: 'غير مذكور') ?></p></section>
            <section class="sheet__section">
              <h3 class="sheet__heading">أمراض سابقة ودخول مستشفى</h3>
              <?php if (!$illnesses): ?>
                <p>لا يوجد</p>
              <?php else: ?>
                <ul class="sheet__list">
                  <?php foreach ($illnesses as $i): ?>
                    <li><?= e(($i['illness_date'] ? format_date($i['illness_date']) . ': ' : '') . $i['description']) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </section>
            <section class="sheet__section">
              <h3 class="sheet__heading">التطعيمات</h3>
              <p>المسجّل <?= (int) $v_done ?><?= $v_schedule ? ' من ' . (int) $v_total . ' في الجدول القومي' : ' تطعيمًا' ?>.<?= $v_last ? ' آخر تسجيل: ' . e(format_date($v_last)) . '.' : '' ?></p>
            </section>
            <section class="sheet__section">
              <h3 class="sheet__heading">آخر قياس نمو</h3>
              <p><?php if ($growth): ?>
                الوزن <?= e(num($growth['weight_kg'])) ?> كجم، الطول <?= e(num($growth['height_cm'])) ?> سم<?= ($show_head && $growth['head_cm'] !== null) ? '، محيط الرأس ' . e(num($growth['head_cm'])) . ' سم' : '' ?> (بتاريخ <?= e(format_date($growth['measured_at'])) ?>).
              <?php else: ?>لا يوجد<?php endif; ?></p>
            </section>
            <?php if ($report['notes'] !== ''): ?>
              <section class="sheet__section"><h3 class="sheet__heading">ملاحظات وأسئلة للطبيب</h3><p><?= nl2br(e($report['notes'])) ?></p></section>
            <?php endif; ?>
          </article>
        </section>
      </div>
    <?php endif; ?>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
