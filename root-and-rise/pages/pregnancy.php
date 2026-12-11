<?php
// "حملي": due date -> week and trimester, tips, checkups the mother records, warning signs,
// and the "تمت الولادة" button. Owner: Member 3. It gives general information, never a diagnosis.
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';

$user_id = (int) $current_user['id'];
$pregnancy = pregnancy_active($user_id);
$errors = [];
$due_value = $pregnancy['due_date'] ?? '';
$birth_value = '';
$checkup = ['date' => '', 'title' => ''];

if (is_post()) {
    csrf_check();
    $action = post_str('action');

    if ($action === 'due_date') {
        $due_value = post_str('due_date');
        $msg = pregnancy_due_date_error($due_value);
        if ($msg === '') {
            pregnancy_save_due_date($user_id, $due_value);
            flash_set('تم حفظ موعد الولادة المتوقع.');
            redirect('pregnancy.php');
        }
        $errors['due_date'] = $msg;
    }

    if ($pregnancy && $action === 'checkup_add') {
        $checkup = ['date' => post_str('checkup_date'), 'title' => post_str('checkup_title')];
        if (!is_valid_date($checkup['date'])) {
            $errors['checkup_date'] = 'اختاري تاريخًا صحيحًا.';
        }
        if ($checkup['title'] === '' || mb_strlen($checkup['title']) > 120) {
            $errors['checkup_title'] = 'اكتبي عنوان الزيارة أو التحليل (حتى 120 حرفًا).';
        }
        if (!$errors) {
            checkup_add((int) $pregnancy['id'], $checkup['date'], $checkup['title']);
            flash_set('تمت إضافة الموعد.');
            redirect('pregnancy.php');
        }
    }

    if ($pregnancy && $action === 'checkup_delete') {
        checkup_delete((int) post_str('checkup_id'), (int) $pregnancy['id']);
        flash_set('تم حذف الموعد.');
        redirect('pregnancy.php');
    }

    // "تمت الولادة": the birth date the mother types becomes the baby's birth date in the add-child form
    if ($pregnancy && $action === 'born') {
        $birth_value = post_str('birth_date');
        $msg = birth_date_error($birth_value);
        if ($msg === '') {
            redirect('child-form.php?pregnancy=' . (int) $pregnancy['id'] . '&birth_date=' . urlencode($birth_value));
        }
        $errors['birth_date'] = $msg;
    }
}

if ($pregnancy) {
    $info = pregnancy_info($pregnancy['due_date']);
    $checkups = checkups_list((int) $pregnancy['id']);
    $tips = mother_list('trimester' . $info['trimester']);
    $emergency = mother_list('pregnancy_emergency');
    $doctor = mother_list('pregnancy_doctor');
    $today = today_iso();
}

$page_title = 'حملي';
$page_css   = ['mother.css', 'guidance.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section stack">

    <nav class="breadcrumb" aria-label="مسار الصفحة">
      <ol class="breadcrumb__list">
        <li><a href="health.php">صحتك</a></li>
        <li aria-current="page">حملي</li>
      </ol>
    </nav>

    <header class="page-header">
      <h1>حملي</h1>
      <p class="lead">تعرّفي على أسبوع حملك ونصائح كل مرحلة، وسجّلي مواعيد زياراتك.</p>
    </header>

    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <?php if (!$pregnancy): ?>
      <section class="mother-card stack" aria-labelledby="due-title">
        <h2 id="due-title">موعد الولادة المتوقع</h2>
        <p>أدخلي الموعد الذي حدّده طبيبك، وسنحسب لكِ أسبوع الحمل.</p>
        <form class="stack" action="pregnancy.php" method="post" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="due_date">
          <div class="form-group">
            <label class="form-label form-label--required" for="due-date">موعد الولادة المتوقع</label>
            <input class="<?= input_class($errors['due_date'] ?? null) ?>" id="due-date" name="due_date" type="date" min="<?= e(add_days(today_iso(), -21)) ?>" max="<?= e(add_days(today_iso(), 280)) ?>" value="<?= e($due_value) ?>"<?= error_attrs('due-date', $errors['due_date'] ?? null) ?> required>
            <?= field_error('due-date', $errors['due_date'] ?? null) ?>
          </div>
          <button class="btn btn--primary" type="submit">حفظ</button>
        </form>
      </section>

    <?php else: ?>
      <section class="mother-card stack" aria-labelledby="week-title">
        <h2 id="week-title">أنتِ في الأسبوع <?= (int) $info['week'] ?><?= $info['days'] > 0 ? ' و ' . arabic_count((int) $info['days'], 'يوم', 'يومين', 'أيام', 'يومًا') : '' ?></h2>
        <p>الثلث <?= ['', 'الأول', 'الثاني', 'الثالث'][$info['trimester']] ?> من الحمل.
          <?php if ($info['days_left'] > 0): ?>
            الموعد المتوقع للولادة: <?= e(format_date($pregnancy['due_date'])) ?>، أي بعد <?= (int) $info['days_left'] ?> يومًا تقريبًا.
          <?php elseif ($info['days_left'] === 0): ?>
            اليوم هو الموعد المتوقع للولادة.
          <?php else: ?>
            مرّ الموعد المتوقع (<?= e(format_date($pregnancy['due_date'])) ?>). تواصلي مع طبيبك لمتابعة حالتك.
          <?php endif; ?>
        </p>
        <progress class="progress" max="100" value="<?= (int) $info['progress'] ?>" aria-label="تقدّم الحمل"></progress>

        <details class="mother-edit">
          <summary>تعديل الموعد المتوقع</summary>
          <form class="stack" action="pregnancy.php" method="post" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="due_date">
            <div class="form-group">
              <label class="form-label" for="due-date">موعد الولادة المتوقع</label>
              <input class="<?= input_class($errors['due_date'] ?? null) ?>" id="due-date" name="due_date" type="date" min="<?= e(add_days(today_iso(), -21)) ?>" max="<?= e(add_days(today_iso(), 280)) ?>" value="<?= e($due_value) ?>"<?= error_attrs('due-date', $errors['due_date'] ?? null) ?>>
              <?= field_error('due-date', $errors['due_date'] ?? null) ?>
            </div>
            <button class="btn btn--outline btn--sm" type="submit">حفظ الموعد</button>
          </form>
        </details>
      </section>

      <section class="guidance-card guidance-card--do" aria-labelledby="tips-title">
        <h2 class="guidance-card__title" id="tips-title">ما تحتاجين معرفته في هذه المرحلة</h2>
        <ul class="guidance-card__list"><?php foreach ($tips as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul>
      </section>

      <section class="stack" aria-labelledby="checkups-title">
        <h2 id="checkups-title">مواعيد المتابعة</h2>
        <p class="text-muted">سجّلي مواعيد زيارات الطبيب والتحاليل والسونار التي حدّدها لكِ.</p>

        <?php if (!$checkups): ?>
          <div class="empty-state">
            <p class="empty-state__title">لا توجد مواعيد مسجّلة</p>
            <p class="empty-state__text">أضيفي أول موعد من النموذج التالي.</p>
          </div>
        <?php else: ?>
          <ul class="checkup-list">
            <?php foreach ($checkups as $c): $is_past = $c['checkup_date'] < $today; ?>
              <li class="checkup<?= $is_past ? ' checkup--past' : '' ?>">
                <div>
                  <strong><?= e($c['title']) ?></strong>
                  <span class="text-muted"><?= e(format_date($c['checkup_date'])) ?> <?= $is_past ? '(انتهى)' : '(قادم)' ?></span>
                </div>
                <form class="inline-form" action="pregnancy.php" method="post" data-confirm="هل تريدين حذف هذا الموعد؟">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="checkup_delete">
                  <input type="hidden" name="checkup_id" value="<?= (int) $c['id'] ?>">
                  <button class="btn btn--outline btn--sm" type="submit" aria-label="حذف موعد <?= e($c['title']) ?>">حذف</button>
                </form>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form class="mother-card stack" action="pregnancy.php" method="post" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="checkup_add">
          <h3>موعد جديد</h3>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label form-label--required" for="checkup-date">التاريخ</label>
              <input class="<?= input_class($errors['checkup_date'] ?? null) ?>" id="checkup-date" name="checkup_date" type="date" value="<?= e($checkup['date']) ?>"<?= error_attrs('checkup-date', $errors['checkup_date'] ?? null) ?> required>
              <?= field_error('checkup-date', $errors['checkup_date'] ?? null) ?>
            </div>
            <div class="form-group">
              <label class="form-label form-label--required" for="checkup-title">ما هو الموعد؟</label>
              <input class="<?= input_class($errors['checkup_title'] ?? null) ?>" id="checkup-title" name="checkup_title" type="text" maxlength="120" placeholder="مثلًا: زيارة الدكتور، سونار" value="<?= e($checkup['title']) ?>"<?= error_attrs('checkup-title', $errors['checkup_title'] ?? null) ?> required>
              <?= field_error('checkup-title', $errors['checkup_title'] ?? null) ?>
            </div>
          </div>
          <button class="btn btn--secondary" type="submit">إضافة الموعد</button>
        </form>
      </section>

      <section class="stack" aria-labelledby="signs-title">
        <h2 id="signs-title">علامات تستدعي الانتباه</h2>
        <div class="signs-grid">
          <section class="signs signs--emergency">
            <h3 class="signs__title">علامات الطوارئ</h3>
            <p class="signs__text">إذا لاحظتِ أيًّا من هذه العلامات فاتصلي بالإسعاف (123) أو توجهي إلى أقرب طوارئ فورًا.</p>
            <ul class="signs__list"><?php foreach ($emergency as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul>
          </section>
          <section class="signs signs--doctor">
            <h3 class="signs__title">علامات تستدعي التواصل مع الطبيب</h3>
            <p class="signs__text">إذا لاحظتِ أيًّا من هذه العلامات فتواصلي مع طبيبك في أقرب وقت.</p>
            <ul class="signs__list"><?php foreach ($doctor as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul>
          </section>
        </div>
      </section>

      <section class="mother-card stack" aria-labelledby="born-title">
        <h2 id="born-title">تمت الولادة؟</h2>
        <p>اكتبي تاريخ الولادة، وسننقلك لإضافة طفلك وتاريخ ميلاده مكتوب تلقائيًا.</p>
        <form class="stack" action="pregnancy.php" method="post" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="born">
          <div class="form-group">
            <label class="form-label form-label--required" for="birth-date">تاريخ الولادة</label>
            <input class="<?= input_class($errors['birth_date'] ?? null) ?>" id="birth-date" name="birth_date" type="date" max="<?= e($today) ?>" value="<?= e($birth_value) ?>"<?= error_attrs('birth-date', $errors['birth_date'] ?? null) ?> required>
            <?= field_error('birth-date', $errors['birth_date'] ?? null) ?>
          </div>
          <button class="btn btn--primary" type="submit">تمت الولادة، أضيفي طفلي</button>
        </form>
      </section>
    <?php endif; ?>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>

    <p class="text-small text-muted">المصادر: <a class="link-block" href="https://www.who.int/health-topics/maternal-health" target="_blank" rel="noopener noreferrer">منظمة الصحة العالمية: صحة الأم</a>، <a class="link-block" href="https://www.mohp.gov.eg/" target="_blank" rel="noopener noreferrer">وزارة الصحة والسكان المصرية</a>.</p>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
