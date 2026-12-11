<?php
// Growth tracker for one child. Owner: Member 3.
// Shows NUMBERS ONLY. The page never says whether a measurement is good or bad.
// It also receives the growth form of the child's page (pages/child.php).
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';

$user_id = (int) $current_user['id'];
$g_errors = [];
$g_values = null;
$g_edit = null;

if (is_post()) {
    csrf_check();
    $child = child_find((int) post_str('child_id'), $user_id);
    if (!$child) {
        redirect('dashboard.php');
    }
    $child_id = (int) $child['id'];
    $back = safe_return_to(post_str('return_to'), 'growth.php?child=' . $child_id);
    $action = post_str('action');
    $record_id = (int) post_str('record_id');

    if ($action === 'delete') {
        growth_delete($record_id, $child_id);
        flash_set('تم حذف القياس.');
        redirect($back);
    }

    if ($action === 'save') {
        $g_values = [
            'measured_at' => post_str('measured_at'),
            'weight_kg'   => post_str('weight_kg'),
            'height_cm'   => post_str('height_cm'),
            'head_cm'     => growth_shows_head($child) ? post_str('head_cm') : '',
        ];
        $date = $g_values['measured_at'];
        if (!is_valid_date($date) || $date > today_iso() || $date < $child['birth_date']) {
            $g_errors['measured_at'] = 'اختاري تاريخًا بين تاريخ ميلاد الطفل واليوم.';
        }
        $weight = is_numeric($g_values['weight_kg']) ? (float) $g_values['weight_kg'] : 0;
        if ($weight < 0.5 || $weight > 150) {
            $g_errors['weight_kg'] = 'اكتبي وزنًا صحيحًا بالكيلوجرام (من 0.5 إلى 150).';
        }
        $height = is_numeric($g_values['height_cm']) ? (float) $g_values['height_cm'] : 0;
        if ($height < 30 || $height > 220) {
            $g_errors['height_cm'] = 'اكتبي طولًا صحيحًا بالسنتيمتر (من 30 إلى 220).';
        }
        $head = null;
        if ($g_values['head_cm'] !== '') {
            $head = is_numeric($g_values['head_cm']) ? (float) $g_values['head_cm'] : 0;
            if ($head < 20 || $head > 70) {
                $g_errors['head_cm'] = 'يجب أن يكون محيط الرأس بين 20 و70 سم.';
            }
        }

        if (!$g_errors) {
            if ($record_id && growth_find($record_id, $child_id)) {
                growth_update($record_id, $child_id, $date, $weight, $height, $head);
            } else {
                growth_add($child_id, $date, $weight, $height, $head);
            }
            flash_set('تم حفظ القياس.');
            redirect($back);
        }
        // keep editing the same measurement after a failed save
        $g_edit = $record_id ? growth_find($record_id, $child_id) : null;
    }
    $children = children_for_user($user_id);
} else {
    $children = children_for_user($user_id);
    $child = child_selected($children);
    if ($child && get_str('edit') !== '') {
        $g_edit = growth_find((int) get_str('edit'), (int) $child['id']);
    }
}
$return_to = '';

$page_title = 'قياسات النمو';
$page_css   = ['tracker.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section stack">

    <header class="page-header">
      <h1>قياسات النمو</h1>
      <p class="lead">سجّلي وزن طفلك وطوله مع كل قياس، واحتفظي بها لعرضها على الطبيب.</p>
    </header>

    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <?php if (!$child): ?>
      <div class="empty-state">
        <p class="empty-state__title">لا يوجد أطفال بعد</p>
        <p class="empty-state__text">أضيفي طفلك لتتابعي قياساته.</p>
        <a class="btn btn--primary" href="child-form.php">إضافة طفل</a>
      </div>
    <?php else: ?>
      <?php include __DIR__ . '/../includes/child-picker.php'; ?>
      <?php include __DIR__ . '/../includes/growth-section.php'; ?>
    <?php endif; ?>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
